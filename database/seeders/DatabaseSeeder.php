<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Biography;
use App\Models\Music;
use App\Models\Achievement;
use App\Models\SocialLink;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin par défaut
        User::firstOrCreate(
            ['email' => 'admin@thenella.com'],
            ['name' => 'Admin', 'password' => Hash::make('Thenella@2024!')]
        );

        // Biographie initiale
        Biography::firstOrCreate([], [
            'name_en'          => 'Bonog Thérèse Ornella',
            'name_fr'          => 'Bonog Thérèse Ornella',
            'hero_title_en'    => 'THENELLA',
            'hero_title_fr'    => 'THENELLA',
            'hero_subtitle_en' => 'Cameroonian Gospel Artist · Evangelist · Worship Leader',
            'hero_subtitle_fr' => 'Artiste Gospel Camerounaise · Évangéliste · Leader de Louange',
            'hero_tagline_en'  => 'Ministering through music that transforms hearts and glorifies God',
            'hero_tagline_fr'  => 'Ministère par la musique qui transforme les cœurs et glorifie Dieu',
            'bio_en' => "Thenella, born Bonog Thérèse Ornella, is a Cameroonian gospel singer, songwriter, worship leader, and evangelist. Her spiritual journey began in a Christian family where her father's miraculous healing experience profoundly shaped her faith.\n\nShe began singing in church choirs at age 7, developing her powerful voice and deep passion for worship. Despite facing challenges, she pursued ministry full-time, releasing her debut album and quickly gaining recognition across Cameroon and beyond.\n\nToday, Thenella travels extensively, ministering at crusades, conferences, and worship events, carrying a message of hope, healing, and divine love through her anointed music.",
            'bio_fr' => "Thenella, née Bonog Thérèse Ornella, est une chanteuse de gospel, auteure-compositrice, leader de louange et évangéliste camerounaise. Son parcours spirituel a commencé dans une famille chrétienne où l'expérience de guérison miraculeuse de son père a profondément façonné sa foi.\n\nElle a commencé à chanter dans les chœurs d'église à 7 ans, développant sa voix puissante et sa profonde passion pour la louange. Malgré les difficultés, elle s'est consacrée à plein temps au ministère, sortant son premier album et gagnant rapidement une reconnaissance à travers le Cameroun et au-delà.\n\nAujourd'hui, Thenella voyage beaucoup, ministrant lors de croisades, conférences et événements de louange, portant un message d'espoir, de guérison et d'amour divin à travers sa musique.",
        ]);

        // Musique initiale
        $songs = [
            ['title_en' => 'Ouvrier de la Moisson', 'title_fr' => 'Ouvrier de la Moisson', 'description_en' => 'Powerful gospel worship song', 'description_fr' => 'Puissant cantique de louange', 'youtube_url' => 'https://www.youtube.com/results?search_query=Thenella+Officiel', 'order' => 1],
            ['title_en' => 'Seigneur Mon Roi',      'title_fr' => 'Seigneur Mon Roi',      'description_en' => 'A deep worship anthem',       'description_fr' => 'Un hymne de louange profonde',  'youtube_url' => 'https://www.youtube.com/results?search_query=Thenella+Officiel', 'order' => 2],
            ['title_en' => "La Gloire de l'Éternel",'title_fr' => "La Gloire de l'Éternel",'description_en' => 'Praise and worship classic',  'description_fr' => 'Classique de louange',            'youtube_url' => 'https://www.youtube.com/results?search_query=Thenella+Officiel', 'order' => 3],
        ];
        foreach ($songs as $song) Music::firstOrCreate(['title_en' => $song['title_en']], $song);

        // Réalisations
        $achievements = [
            ['icon' => 'fas fa-music',        'title_en' => 'Albums Released',          'title_fr' => 'Albums Publiés',               'description_en' => 'Multiple anointed gospel albums reaching souls across Africa', 'description_fr' => 'Plusieurs albums de gospel touchant des âmes à travers l\'Afrique', 'order' => 1],
            ['icon' => 'fas fa-globe-africa',  'title_en' => 'Nations Reached',          'title_fr' => 'Nations Atteintes',            'description_en' => 'Ministry extended across Central and West Africa', 'description_fr' => 'Ministère étendu à travers l\'Afrique centrale et occidentale', 'order' => 2],
            ['icon' => 'fas fa-church',        'title_en' => 'Crusades & Conferences',   'title_fr' => 'Croisades & Conférences',      'description_en' => 'Ministered at major Christian gatherings', 'description_fr' => 'Ministère lors de grands rassemblements chrétiens', 'order' => 3],
            ['icon' => 'fas fa-hands-praying', 'title_en' => 'Souls Won for Christ',     'title_fr' => 'Âmes Gagnées pour Christ',     'description_en' => 'Thousands encountered Jesus through ministry', 'description_fr' => 'Des milliers ont rencontré Jésus à travers le ministère', 'order' => 4],
        ];
        foreach ($achievements as $a) Achievement::firstOrCreate(['title_en' => $a['title_en']], $a);

        // Réseaux sociaux
        $platforms = [
            ['platform' => 'youtube',   'label_en' => 'YouTube',   'label_fr' => 'YouTube',   'icon' => 'fab fa-youtube',   'url' => 'https://www.youtube.com/results?search_query=Thenella+Officiel', 'description_en' => 'Official music videos and worship sessions', 'description_fr' => 'Vidéos musicales officielles et sessions de louange', 'order' => 1],
            ['platform' => 'tiktok',    'label_en' => 'TikTok',    'label_fr' => 'TikTok',    'icon' => 'fab fa-tiktok',    'url' => 'https://www.tiktok.com/search?q=thenella%20gospel',            'description_en' => 'Short videos and behind the scenes',           'description_fr' => 'Vidéos courtes et coulisses',                          'order' => 2],
            ['platform' => 'facebook',  'label_en' => 'Facebook',  'label_fr' => 'Facebook',  'icon' => 'fab fa-facebook',  'url' => 'https://www.facebook.com/search/top?q=thenella%20gospel',      'description_en' => 'Thenella Ministries official page',             'description_fr' => 'Page officielle Thenella Ministries',                  'order' => 3],
            ['platform' => 'instagram', 'label_en' => 'Instagram', 'label_fr' => 'Instagram', 'icon' => 'fab fa-instagram', 'url' => 'https://www.instagram.com/explore/tags/thenella/',              'description_en' => 'Personal ministry moments',                     'description_fr' => 'Moments personnels du ministère',                      'order' => 4],
        ];
        foreach ($platforms as $p) SocialLink::firstOrCreate(['platform' => $p['platform']], $p);

        // Paramètres
        $settings = [
            'contact_email'    => 'contact@thenellaministries.com',
            'contact_phone'    => '+237 XXX XXX XXX',
            'contact_city'     => 'Douala, Cameroun',
            'footer_text_en'   => '© 2024 THENELLA Ministries. All rights reserved. | Designed with ❤️ for gospel music lovers',
            'footer_text_fr'   => '© 2024 Ministères THENELLA. Tous droits réservés. | Conçu avec ❤️ pour les amateurs de musique gospel',
            'meta_title'       => 'THENELLA – Gospel Artist from Cameroon',
            'meta_description' => 'Official website of THENELLA, Cameroonian Gospel Artist, Evangelist and Worship Leader.',
        ];
        foreach ($settings as $key => $value) Setting::set($key, $value);
    }
}
