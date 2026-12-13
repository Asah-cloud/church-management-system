<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parish_website_settings', function (Blueprint $table) {
            $table->string('hero_eyebrow')->nullable();
            $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('history_heading')->nullable();
            $table->text('history_content')->nullable();
            $table->text('outstations_intro')->nullable();
            $table->string('outstation_one_name')->nullable();
            $table->string('outstation_one_location')->nullable();
            $table->string('outstation_two_name')->nullable();
            $table->string('outstation_two_location')->nullable();
            $table->string('mission_title')->nullable();
            $table->text('mission_description')->nullable();
            $table->string('parish_life_heading')->nullable();
            $table->text('parish_life_description')->nullable();
            $table->text('parish_life_groups')->nullable();
            $table->string('gallery_heading')->nullable();
            $table->text('gallery_description')->nullable();
        });

        DB::table('parish_website_settings')->where('id', 1)->update([
            'hero_eyebrow' => 'Archdiocese of Accra',
            'hero_title' => 'A parish family rooted in faith, peace and mission.',
            'hero_description' => 'Welcome to Our Lady Queen of Peace Catholic Church, Madina — a home where every member is invited to encounter Christ, grow in faith, and serve one another.',
            'history_heading' => 'A Brief History of Our Lady Queen of Peace',
            'history_content' => "Our Lady Queen of Peace Catholic Church, Madina, is one of the vibrant parishes in the Archdiocese of Accra, established to serve the spiritual needs of the growing Catholic community in Madina and its surrounding areas.\n\nThe parish began as a small Catholic community under the pastoral care of dedicated priests and committed lay faithful who gathered regularly for the celebration of the Holy Eucharist and other sacramental activities. Through God's grace, unwavering faith, and the generous support of parishioners, the community steadily grew in numbers, faith, and mission.\n\nSince its establishment as a parish, Our Lady Queen of Peace has continued to flourish under the leadership of successive Parish Priests and Assistant Priests, each contributing significantly to its spiritual, pastoral, and infrastructural development. Over the years, the parish has expanded its facilities, strengthened its pastoral ministries, and nurtured vibrant societies and associations dedicated to evangelisation, youth formation, charitable outreach, and community service.",
            'outstations_intro' => 'In response to the growing Catholic population in neighbouring communities, the parish has given birth to two flourishing outstations — bringing the Church closer to the faithful.',
            'outstation_one_name' => 'Our Lady of Apostles Catholic Church',
            'outstation_one_location' => 'Madina West',
            'outstation_two_name' => 'Our Lady of Fatima Catholic Church',
            'outstation_two_location' => 'Abokobi',
            'mission_title' => 'Proclaim. Celebrate. Serve.',
            'mission_description' => 'Guided by the patronage of Our Lady, Queen of Peace, we remain steadfast in proclaiming the Gospel, celebrating the Sacraments, promoting Christian values, and fostering peace, unity and love among all God’s people.',
            'parish_life_heading' => 'Many gifts, one parish family.',
            'parish_life_description' => 'Our parish is enriched by organisations and ministries that form faith, support one another, and put the Gospel into action.',
            'parish_life_groups' => "Parish Pastoral Council (PPC)\nKnights and Ladies\nCatholic Women Association (CWA)\nChristian Mothers Association (CMA)\nSacred Heart Confraternity\nSt. Vincent de Paul Society\nYouth Council\nChoirs\nCatechists\nLectors\nUshers",
            'gallery_heading' => 'Moments from our parish family',
            'gallery_description' => 'Celebrate the life, worship, service and fellowship of Our Lady Queen of Peace Catholic Church, Madina.',
            'updated_at' => now(),
        ]);

        Schema::create('parish_gallery_images', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('caption')->nullable();
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parish_gallery_images');

        Schema::table('parish_website_settings', function (Blueprint $table) {
            $table->dropColumn([
                'hero_eyebrow',
                'hero_title',
                'hero_description',
                'history_heading',
                'history_content',
                'outstations_intro',
                'outstation_one_name',
                'outstation_one_location',
                'outstation_two_name',
                'outstation_two_location',
                'mission_title',
                'mission_description',
                'parish_life_heading',
                'parish_life_description',
                'parish_life_groups',
                'gallery_heading',
                'gallery_description',
            ]);
        });
    }
};
