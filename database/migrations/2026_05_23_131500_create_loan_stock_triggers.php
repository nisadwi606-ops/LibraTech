<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_loans_after_insert_stock');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_loans_after_update_stock');

        DB::unprepared(
            "CREATE TRIGGER trg_loans_after_insert_stock
            AFTER INSERT ON loans
            FOR EACH ROW
            BEGIN
                IF NEW.status IN ('approved', 'borrowed', 'late') THEN
                    UPDATE books
                    SET available_stock = GREATEST(available_stock - NEW.quantity, 0)
                    WHERE id = NEW.book_id;
                END IF;
            END"
        );

        DB::unprepared(
            "CREATE TRIGGER trg_loans_after_update_stock
            AFTER UPDATE ON loans
            FOR EACH ROW
            BEGIN
                DECLARE old_active TINYINT(1) DEFAULT 0;
                DECLARE new_active TINYINT(1) DEFAULT 0;

                IF OLD.status IN ('approved', 'borrowed', 'late') THEN
                    SET old_active = 1;
                END IF;

                IF NEW.status IN ('approved', 'borrowed', 'late') THEN
                    SET new_active = 1;
                END IF;

                IF old_active = 1 AND new_active = 0 THEN
                    UPDATE books
                    SET available_stock = available_stock + OLD.quantity
                    WHERE id = OLD.book_id;
                ELSEIF old_active = 0 AND new_active = 1 THEN
                    UPDATE books
                    SET available_stock = GREATEST(available_stock - NEW.quantity, 0)
                    WHERE id = NEW.book_id;
                ELSEIF old_active = 1 AND new_active = 1 THEN
                    IF OLD.book_id <> NEW.book_id THEN
                        UPDATE books
                        SET available_stock = available_stock + OLD.quantity
                        WHERE id = OLD.book_id;

                        UPDATE books
                        SET available_stock = GREATEST(available_stock - NEW.quantity, 0)
                        WHERE id = NEW.book_id;
                    ELSEIF OLD.quantity <> NEW.quantity THEN
                        UPDATE books
                        SET available_stock = GREATEST(available_stock + OLD.quantity - NEW.quantity, 0)
                        WHERE id = NEW.book_id;
                    END IF;
                END IF;
            END"
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_loans_after_insert_stock');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_loans_after_update_stock');
    }
};

