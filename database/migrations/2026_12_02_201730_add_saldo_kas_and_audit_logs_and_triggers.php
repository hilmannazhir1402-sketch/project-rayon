<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rayons', function (Blueprint $table): void {
            $table->integer('saldo_kas')->default(0)->after('nama_rayon');
        });

        Schema::create('kas_audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('kas_rayon_id')->nullable()->index();
            $table->foreignId('rayon_id')->nullable()->constrained('rayons')->nullOnDelete();
            $table->string('aksi', 20);
            $table->string('jenis', 20);
            $table->integer('nominal');
            $table->integer('saldo_setelah')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aksi', 50);
            $table->string('modul', 50);
            $table->text('deskripsi');
            $table->timestamps();
        });

        $this->backfillRayonCashBalances();
        $this->createDatabaseTriggers();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->dropDatabaseTriggers();

        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('kas_audit_logs');

        Schema::table('rayons', function (Blueprint $table): void {
            $table->dropColumn('saldo_kas');
        });
    }

    /**
     * Sinkronkan saldo_kas untuk rayon yang sudah memiliki data kas_rayons.
     */
    private function backfillRayonCashBalances(): void
    {
        $balances = DB::table('kas_rayons')
            ->selectRaw("rayon_id, COALESCE(SUM(CASE WHEN jenis = 'pemasukan' THEN nominal ELSE -nominal END), 0) as total")
            ->groupBy('rayon_id')
            ->pluck('total', 'rayon_id');

        foreach ($balances as $rayonId => $total) {
            DB::table('rayons')
                ->where('id', $rayonId)
                ->update(['saldo_kas' => (int) $total]);
        }
    }

    /**
     * Buat trigger SQL pada kas_rayons untuk sinkronisasi saldo_kas dan pencatatan audit otomatis.
     */
    private function createDatabaseTriggers(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            DB::unprepared(<<<'SQL'
                CREATE TRIGGER trg_kas_rayons_after_insert
                AFTER INSERT ON kas_rayons
                FOR EACH ROW
                BEGIN
                    UPDATE rayons
                    SET saldo_kas = saldo_kas + CASE
                        WHEN NEW.jenis = 'pemasukan' THEN NEW.nominal
                        ELSE -NEW.nominal
                    END,
                    updated_at = CURRENT_TIMESTAMP
                    WHERE id = NEW.rayon_id;

                    INSERT INTO kas_audit_logs (kas_rayon_id, rayon_id, aksi, jenis, nominal, saldo_setelah, keterangan, created_at)
                    VALUES (
                        NEW.id,
                        NEW.rayon_id,
                        'INSERT',
                        NEW.jenis,
                        NEW.nominal,
                        COALESCE((SELECT saldo_kas FROM rayons WHERE id = NEW.rayon_id), 0),
                        NEW.keterangan,
                        CURRENT_TIMESTAMP
                    );
                END;
            SQL);

            DB::unprepared(<<<'SQL'
                CREATE TRIGGER trg_kas_rayons_after_update
                AFTER UPDATE ON kas_rayons
                FOR EACH ROW
                BEGIN
                    UPDATE rayons
                    SET saldo_kas = saldo_kas - CASE
                        WHEN OLD.jenis = 'pemasukan' THEN OLD.nominal
                        ELSE -OLD.nominal
                    END,
                    updated_at = CURRENT_TIMESTAMP
                    WHERE id = OLD.rayon_id;

                    UPDATE rayons
                    SET saldo_kas = saldo_kas + CASE
                        WHEN NEW.jenis = 'pemasukan' THEN NEW.nominal
                        ELSE -NEW.nominal
                    END,
                    updated_at = CURRENT_TIMESTAMP
                    WHERE id = NEW.rayon_id;

                    INSERT INTO kas_audit_logs (kas_rayon_id, rayon_id, aksi, jenis, nominal, saldo_setelah, keterangan, created_at)
                    VALUES (
                        NEW.id,
                        NEW.rayon_id,
                        'UPDATE',
                        NEW.jenis,
                        NEW.nominal,
                        COALESCE((SELECT saldo_kas FROM rayons WHERE id = NEW.rayon_id), 0),
                        NEW.keterangan,
                        CURRENT_TIMESTAMP
                    );
                END;
            SQL);

            DB::unprepared(<<<'SQL'
                CREATE TRIGGER trg_kas_rayons_after_delete
                AFTER DELETE ON kas_rayons
                FOR EACH ROW
                BEGIN
                    UPDATE rayons
                    SET saldo_kas = saldo_kas - CASE
                        WHEN OLD.jenis = 'pemasukan' THEN OLD.nominal
                        ELSE -OLD.nominal
                    END,
                    updated_at = CURRENT_TIMESTAMP
                    WHERE id = OLD.rayon_id;

                    INSERT INTO kas_audit_logs (kas_rayon_id, rayon_id, aksi, jenis, nominal, saldo_setelah, keterangan, created_at)
                    VALUES (
                        OLD.id,
                        CASE WHEN EXISTS (SELECT 1 FROM rayons WHERE id = OLD.rayon_id) THEN OLD.rayon_id ELSE NULL END,
                        'DELETE',
                        OLD.jenis,
                        OLD.nominal,
                        COALESCE((SELECT saldo_kas FROM rayons WHERE id = OLD.rayon_id), 0),
                        OLD.keterangan,
                        CURRENT_TIMESTAMP
                    );
                END;
            SQL);

            return;
        }

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $this->dropDatabaseTriggers();

            DB::unprepared(<<<'SQL'
                CREATE TRIGGER trg_kas_rayons_after_insert
                AFTER INSERT ON kas_rayons
                FOR EACH ROW
                BEGIN
                    UPDATE rayons
                    SET saldo_kas = saldo_kas + IF(NEW.jenis = 'pemasukan', NEW.nominal, -NEW.nominal),
                        updated_at = CURRENT_TIMESTAMP
                    WHERE id = NEW.rayon_id;

                    INSERT INTO kas_audit_logs (kas_rayon_id, rayon_id, aksi, jenis, nominal, saldo_setelah, keterangan, created_at)
                    VALUES (
                        NEW.id,
                        NEW.rayon_id,
                        'INSERT',
                        NEW.jenis,
                        NEW.nominal,
                        COALESCE((SELECT saldo_kas FROM rayons WHERE id = NEW.rayon_id), 0),
                        NEW.keterangan,
                        CURRENT_TIMESTAMP
                    );
                END
            SQL);

            DB::unprepared(<<<'SQL'
                CREATE TRIGGER trg_kas_rayons_after_update
                AFTER UPDATE ON kas_rayons
                FOR EACH ROW
                BEGIN
                    UPDATE rayons
                    SET saldo_kas = saldo_kas - IF(OLD.jenis = 'pemasukan', OLD.nominal, -OLD.nominal),
                        updated_at = CURRENT_TIMESTAMP
                    WHERE id = OLD.rayon_id;

                    UPDATE rayons
                    SET saldo_kas = saldo_kas + IF(NEW.jenis = 'pemasukan', NEW.nominal, -NEW.nominal),
                        updated_at = CURRENT_TIMESTAMP
                    WHERE id = NEW.rayon_id;

                    INSERT INTO kas_audit_logs (kas_rayon_id, rayon_id, aksi, jenis, nominal, saldo_setelah, keterangan, created_at)
                    VALUES (
                        NEW.id,
                        NEW.rayon_id,
                        'UPDATE',
                        NEW.jenis,
                        NEW.nominal,
                        COALESCE((SELECT saldo_kas FROM rayons WHERE id = NEW.rayon_id), 0),
                        NEW.keterangan,
                        CURRENT_TIMESTAMP
                    );
                END
            SQL);

            DB::unprepared(<<<'SQL'
                CREATE TRIGGER trg_kas_rayons_after_delete
                AFTER DELETE ON kas_rayons
                FOR EACH ROW
                BEGIN
                    DECLARE target_rayon_id BIGINT UNSIGNED DEFAULT NULL;
                    DECLARE current_balance INT DEFAULT 0;

                    IF EXISTS (SELECT 1 FROM rayons WHERE id = OLD.rayon_id) THEN
                        UPDATE rayons
                        SET saldo_kas = saldo_kas - IF(OLD.jenis = 'pemasukan', OLD.nominal, -OLD.nominal),
                            updated_at = CURRENT_TIMESTAMP
                        WHERE id = OLD.rayon_id;

                        SET target_rayon_id = OLD.rayon_id;
                        SELECT saldo_kas INTO current_balance FROM rayons WHERE id = OLD.rayon_id;
                    END IF;

                    INSERT INTO kas_audit_logs (kas_rayon_id, rayon_id, aksi, jenis, nominal, saldo_setelah, keterangan, created_at)
                    VALUES (
                        OLD.id,
                        target_rayon_id,
                        'DELETE',
                        OLD.jenis,
                        OLD.nominal,
                        current_balance,
                        OLD.keterangan,
                        CURRENT_TIMESTAMP
                    );
                END
            SQL);
        }
    }

    /**
     * Drop SQL triggers on kas_rayons.
     */
    private function dropDatabaseTriggers(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['sqlite', 'mysql', 'mariadb'], true)) {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_kas_rayons_after_insert');
            DB::unprepared('DROP TRIGGER IF EXISTS trg_kas_rayons_after_update');
            DB::unprepared('DROP TRIGGER IF EXISTS trg_kas_rayons_after_delete');
        }
    }
};
