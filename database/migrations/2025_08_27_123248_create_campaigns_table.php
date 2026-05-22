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
            Schema::create('campaigns', function (Blueprint $table) {
                $table->id();

                $table->string('title');
                $table->text('description')->nullable();

                // 🔥 الجديد (أساسي)
                $table->unsignedBigInteger('item_id');

                // (مؤقت) خليه إذا تستخدمه في الفلترة
                $table->unsignedBigInteger('category_id')->nullable();

                $table->unsignedBigInteger('admin_id');

                // 🎯 شروط الاستهداف (كما هي عندك)
                $table->string('need_level')->nullable();
                $table->boolean('has_income')->nullable();
                $table->string('humanitarian_status')->nullable();
                $table->string('special_need_type')->nullable();

                $table->integer('child_age_from')->nullable();
                $table->integer('child_age_to')->nullable();

                // 🎯 عدد المستفيدين (مش كمية مخزون)
                $table->integer('quantity');

                // 🎯 حالة الحملة
                $table->enum('status', [
                    'pending',
                    'family_distribution',
                    'inProgress',
                    'Finished'
                ])->default('pending');

                $table->boolean('isDelete')->default(0);

                $table->timestamps();

                // 🔗 العلاقات
                $table->foreign('item_id')->references('id')->on('items');
                $table->foreign('admin_id')->references('id')->on('admins');

                // (اختياري)
                $table->foreign('category_id')->references('id')->on('categories');
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('campaigns');
        }
    };
