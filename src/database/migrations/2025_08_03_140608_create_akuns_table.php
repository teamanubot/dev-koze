    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        /**
         * Run the migrations.
         */
        public function up(): void
        {
            Schema::create('akuns', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('nomor');
                $table->string('agama');
                $table->string('email')->unique();
                $table->string('tempat_lahir');
                $table->date('tanggal_lahir');
                $table->string('kontak_rekan')->nullable()->default(null);
                $table->string('hubungan_rekan')->nullable()->default(null);
                $table->string('kendaraan')->nullable()->default(null);
                $table->string('plat_kendaraan')->nullable()->default(null);
                $table->string('password');
                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('akuns');
        }
    };
