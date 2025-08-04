use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('persianas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aula_id')->constrained()->onDelete('cascade');
            $table->string('posicion');
            $table->integer('altura');
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('persianas');
    }
}; 