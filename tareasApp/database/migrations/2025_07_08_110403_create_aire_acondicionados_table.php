use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('aire_acondicionados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aula_id')->constrained()->onDelete('cascade');
            $table->float('temperatura');
            $table->string('estado');
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('aire_acondicionados');
    }
};