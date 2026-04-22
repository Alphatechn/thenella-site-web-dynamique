@extends('layouts.app')

@push('styles')
<style>
:root {
    --primary: #8B4513;
    --secondary: #DAA520;
    --accent: #4A6B22;
    --light: #F8F5F0;
    --dark: #2C1810;
    --text: #333333;
    --text-light: #777777;
    --white: #FFFFFF;
    --shadow: 0 5px 15px rgba(0,0,0,.1);
    --transition: all .3s ease;
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Poppins',sans-serif;line-height:1.6;color:var(--text);background:var(--light);overflow-x:hidden}
h1,h2,h3,h4{font-family:'Playfair Display',serif;font-weight:600;line-height:1.3;margin-bottom:1rem}
.container{width:100%;max-width:1200px;margin:0 auto;padding:0 20px}
section{padding:80px 0}
.section-title{text-align:center;margin-bottom:50px;position:relative}
.section-title h2{font-size:2.5rem;color:var(--dark);display:inline-block;position:relative}
.section-title h2:after{content:'';position:absolute;width:70px;height:3px;background:var(--secondary);bottom:-10px;left:50%;transform:translateX(-50%)}
.btn{display:inline-block;background:var(--primary);color:var(--white);padding:12px 30px;border-radius:30px;text-decoration:none;font-weight:500;transition:var(--transition);border:none;cursor:pointer;font-size:1rem}
.btn:hover{background:var(--secondary);color:var(--dark);transform:translateY(-3px);box-shadow:var(--shadow)}
.btn-outline{background:transparent;border:2px solid var(--primary);color:var(--primary)}
.btn-outline:hover{background:var(--primary);color:var(--white)}
/* HEADER */
header{position:fixed;top:0;left:0;width:100%;z-index:1000;background:rgba(255,255,255,.95);box-shadow:0 2px 10px rgba(0,0,0,.1);transition:var(--transition)}
header.scrolled{padding:10px 0;background:rgba(255,255,255,.98)}
.navbar{display:flex;justify-content:space-between;align-items:center;padding:20px 0}
.logo{font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:var(--primary);text-decoration:none}
.logo span{color:var(--secondary)}
.nav-links{display:flex;list-style:none}
.nav-links li{margin-left:30px}
.nav-links a{color:var(--dark);text-decoration:none;font-weight:500;transition:var(--transition);position:relative}
.nav-links a:hover{color:var(--primary)}
.nav-links a:after{content:'';position:absolute;width:0;height:2px;background:var(--primary);left:0;bottom:-5px;transition:var(--transition)}
.nav-links a:hover:after{width:100%}
.language-switcher{display:flex;margin-left:30px}
.lang-btn{background:none;border:none;color:var(--text-light);font-weight:500;cursor:pointer;padding:5px 10px;border-radius:3px;transition:var(--transition)}
.lang-btn.active{color:var(--primary);background:rgba(139,69,19,.1)}
.hamburger{display:none;cursor:pointer;font-size:1.5rem;color:var(--primary);z-index:1001;position:relative;padding:10px;border-radius:5px;transition:var(--transition)}
.hamburger:hover{background-color:rgba(139,69,19,.1)}
/* HERO */
.hero{height:100vh;background:linear-gradient(rgba(44,24,16,.72),rgba(44,24,16,.72)),
    url('{{ $biography && $biography->hero_image ? Storage::url($biography->hero_image) : "https://images.unsplash.com/photo-1510915361894-db8b60106cb1?w=1600&q=80" }}')
    center/cover no-repeat;display:flex;align-items:center;text-align:center;color:var(--white);position:relative;overflow:hidden}
.hero-content{max-width:800px;margin:0 auto;padding:0 20px}
.hero h1{font-size:4rem;margin-bottom:20px;color:var(--white);opacity:0;transform:translateY(30px);animation:fadeUp 1s forwards .5s}
.hero p{font-size:1.2rem;margin-bottom:30px;opacity:0;transform:translateY(30px);animation:fadeUp 1s forwards 1s}
.hero p.tagline{animation-delay:1.3s}
.hero-btns{opacity:0;transform:translateY(30px);animation:fadeUp 1s forwards 1.6s}
.hero-btns .btn{margin:0 10px}
@keyframes fadeUp{to{opacity:1;transform:translateY(0)}}
/* BIOGRAPHY */
.biography{background:var(--white)}
.bio-content{display:flex;align-items:center;gap:50px}
.bio-img{flex:1;border-radius:10px;overflow:hidden;box-shadow:var(--shadow)}
.bio-img img{width:100%;height:auto;display:block;transition:var(--transition)}
.bio-img:hover img{transform:scale(1.05)}
.bio-text{flex:1}
.bio-text h3{font-size:1.8rem;color:var(--primary);margin-bottom:20px}
.bio-text p{margin-bottom:20px;color:var(--text-light)}
/* ACHIEVEMENTS */
.achievements{background:var(--light)}
.achievements-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px}
.achievement-card{background:var(--white);border-radius:10px;padding:30px;text-align:center;box-shadow:var(--shadow);transition:var(--transition)}
.achievement-card:hover{transform:translateY(-10px)}
.achievement-icon{font-size:2.5rem;color:var(--secondary);margin-bottom:20px}
.achievement-card h3{font-size:1.3rem;color:var(--dark)}
.achievement-card p{color:var(--text-light);margin-top:10px;font-size:.9rem}
/* MUSIC */
.music{background:var(--white)}
.music-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:30px}
.music-card{background:var(--light);border-radius:10px;overflow:hidden;box-shadow:var(--shadow);transition:var(--transition)}
.music-card:hover{transform:translateY(-10px)}
.music-img{height:200px;overflow:hidden;background:#ddd}
.music-img img{width:100%;height:100%;object-fit:cover;transition:var(--transition)}
.music-img .no-cover{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:3rem;color:var(--primary);background:linear-gradient(135deg,#f0e0d0,#e8d5b7)}
.music-card:hover .music-img img{transform:scale(1.1)}
.music-info{padding:20px}
.music-info h3{font-size:1.3rem;color:var(--dark)}
.music-info p{color:var(--text-light);margin-bottom:15px}
.music-links{display:flex;gap:10px;flex-wrap:wrap}
.music-links a{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:20px;text-decoration:none;font-size:.85rem;font-weight:500;transition:var(--transition);background:var(--primary);color:var(--white)}
.music-links a:hover{background:var(--secondary);opacity:.95;transform:translateY(-2px)}
/* MEDIA/GALLERY */
.media{background:var(--light)}
.media-slider{position:relative;overflow:hidden;border-radius:10px;box-shadow:var(--shadow)}
.slider-container{display:flex;transition:transform .5s ease}
.slide{min-width:100%;position:relative}
.slide img{width:100%;height:500px;object-fit:cover;display:block}
.slide-caption{position:absolute;bottom:0;left:0;width:100%;background:linear-gradient(transparent,rgba(0,0,0,.8));color:var(--white);padding:20px}
.slider-controls{position:absolute;top:50%;width:100%;display:flex;justify-content:space-between;padding:0 20px;transform:translateY(-50%)}
.slider-btn{background:rgba(255,255,255,.8);border:none;width:50px;height:50px;border-radius:50%;font-size:1.2rem;color:var(--primary);cursor:pointer;transition:var(--transition)}
.slider-btn:hover{background:var(--white)}
/* ACCOUNTS */
.accounts{background:var(--white)}
.accounts-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px}
.account-card{background:var(--light);border-radius:10px;padding:30px;text-align:center;box-shadow:var(--shadow);transition:var(--transition)}
.account-card:hover{transform:translateY(-10px)}
.account-icon{font-size:2.5rem;margin-bottom:20px}
.youtube .account-icon{color:#FF0000}
.tiktok .account-icon{color:#000}
.facebook .account-icon{color:#1877F2}
.instagram .account-icon{color:#E4405F}
.account-card h3{font-size:1.3rem;color:var(--dark);margin-bottom:15px}
.account-links{list-style:none}
.account-links li{margin-bottom:10px}
.account-links a{color:var(--primary);text-decoration:none;transition:var(--transition);display:flex;align-items:center;justify-content:center;gap:10px}
.account-links a:hover{color:var(--secondary)}
.song-icon{color:var(--secondary)}
/* CONTACT */
.contact{background:var(--light)}
.contact-form{max-width:600px;margin:0 auto;background:var(--white);padding:40px;border-radius:10px;box-shadow:var(--shadow)}
.form-group{margin-bottom:20px}
.form-group label{display:block;margin-bottom:8px;color:var(--dark);font-weight:500}
.form-group input,.form-group textarea,.form-group select{width:100%;padding:12px 15px;border:1px solid #ddd;border-radius:5px;font-family:'Poppins',sans-serif;transition:var(--transition);font-size:1rem}
.form-group input:focus,.form-group textarea:focus,.form-group select:focus{outline:none;border-color:var(--primary)}
.alert-success{background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:15px 20px;border-radius:8px;margin-bottom:20px;font-weight:500}
/* FOOTER */
footer{background:var(--dark);color:var(--white);padding:60px 0 30px}
.footer-content{display:flex;justify-content:space-between;flex-wrap:wrap;gap:40px;margin-bottom:40px}
.footer-col{flex:1;min-width:250px}
.footer-col h3{font-size:1.3rem;color:var(--white);margin-bottom:20px;position:relative;padding-bottom:10px}
.footer-col h3:after{content:'';position:absolute;width:50px;height:2px;background:var(--secondary);bottom:0;left:0}
.footer-col p{color:#bbb;margin-bottom:20px}
.social-icons{display:flex;gap:15px;margin-top:20px}
.social-icons a{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;background:rgba(255,255,255,.1);border-radius:50%;color:var(--white);text-decoration:none;transition:var(--transition)}
.social-icons a:hover{background:var(--secondary);color:var(--dark);transform:translateY(-5px)}
.footer-links{list-style:none}
.footer-links li{margin-bottom:10px}
.footer-links a{color:#bbb;text-decoration:none;transition:var(--transition)}
.footer-links a:hover{color:var(--secondary);padding-left:5px}
.footer-links li i{margin-right:8px;color:var(--secondary)}
.copyright{text-align:center;padding-top:30px;border-top:1px solid rgba(255,255,255,.1);color:#bbb;font-size:.9rem}
/* RESPONSIVE */
@media(max-width:992px){.bio-content{flex-direction:column}.bio-img,.bio-text{flex:none;width:100%}.hero h1{font-size:3rem}}
@media(max-width:768px){
    .hamburger{display:block}
    .nav-links{position:fixed;top:80px;left:0;width:100%;background:var(--white);flex-direction:column;align-items:center;padding:20px 0;box-shadow:0 10px 15px rgba(0,0,0,.1);transform:translateY(-100%);opacity:0;transition:var(--transition);z-index:999}
    .nav-links.active{transform:translateY(0);opacity:1}
    .nav-links li{margin:15px 0}
    .language-switcher{margin-left:0;justify-content:center;margin-top:20px}
    .hero h1{font-size:2.5rem}
    .section-title h2{font-size:2rem}
    .slider-btn{width:40px;height:40px;font-size:1rem}
    .slide img{height:400px}
}
@media(max-width:576px){.hero h1{font-size:2rem}.hero-btns .btn{display:block;margin:10px auto;width:80%}.slide img{height:300px}}
</style>
@endpush

@section('content')
{{-- HEADER --}}
<header id="header">
    <div class="container">
        <nav class="navbar">
            <a href="#" class="logo">THEN<span>ELLA</span></a>
            <div class="hamburger" id="hamburger"><i class="fas fa-bars"></i></div>
            <ul class="nav-links" id="nav-links">
                <li><a href="#home"         class="nav-en" data-en="Home" data-fr="Accueil">Home</a></li>
                <li><a href="#biography"    class="nav-en" data-en="Biography" data-fr="Biographie">Biography</a></li>
                <li><a href="#achievements" class="nav-en" data-en="Achievements" data-fr="Réalisations">Achievements</a></li>
                <li><a href="#music"        class="nav-en" data-en="Music" data-fr="Musique">Music</a></li>
                @if($gallery->count())
                <li><a href="#media"        class="nav-en" data-en="Gallery" data-fr="Galerie">Gallery</a></li>
                @endif
                <li><a href="#accounts"     class="nav-en" data-en="Accounts" data-fr="Comptes">Accounts</a></li>
                <li><a href="#contact"      class="nav-en" data-en="Contact" data-fr="Contact">Contact</a></li>
                <li class="language-switcher">
                    <button class="lang-btn active" id="lang-en">EN</button>
                    <button class="lang-btn" id="lang-fr">FR</button>
                </li>
            </ul>
        </nav>
    </div>
</header>

{{-- HERO --}}
<section class="hero" id="home">
    <div class="hero-content">
        <h1 data-en="{{ $biography->hero_title_en ?? 'THENELLA' }}"
            data-fr="{{ $biography->hero_title_fr ?? 'THENELLA' }}">
            {{ $biography->hero_title_en ?? 'THENELLA' }}
        </h1>
        <p data-en="{{ $biography->hero_subtitle_en ?? '' }}"
           data-fr="{{ $biography->hero_subtitle_fr ?? '' }}">
            {{ $biography->hero_subtitle_en ?? 'Cameroonian Gospel Artist · Evangelist · Worship Leader' }}
        </p>
        @if($biography && ($biography->hero_tagline_en || $biography->hero_tagline_fr))
        <p class="tagline"
           data-en="{{ $biography->hero_tagline_en }}"
           data-fr="{{ $biography->hero_tagline_fr }}">
            {{ $biography->hero_tagline_en }}
        </p>
        @endif
        <div class="hero-btns">
            <a href="#music"   class="btn"         data-en="Listen to Music"    data-fr="Écouter la Musique">Listen to Music</a>
            <a href="#contact" class="btn btn-outline" data-en="Book for Ministry" data-fr="Réserver pour le Ministère">Book for Ministry</a>
        </div>
    </div>
</section>

{{-- BIOGRAPHY --}}
<section class="biography" id="biography">
    <div class="container">
        <div class="section-title">
            <h2 data-en="Her Story" data-fr="Son Histoire">Her Story</h2>
        </div>
        <div class="bio-content">
            <div class="bio-img">
                @if($biography && $biography->photo)
                    <img src="{{ Storage::url($biography->photo) }}" alt="{{ $biography->name_en }}">
                @else
                    <img src="https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=600&q=80" alt="THENELLA">
                @endif
            </div>
            <div class="bio-text">
                <h3 data-en="{{ $biography->name_en ?? 'Bonog Thérèse Ornella' }}"
                    data-fr="{{ $biography->name_fr ?? 'Bonog Thérèse Ornella' }}">
                    {{ $biography->name_en ?? 'Bonog Thérèse Ornella' }}
                </h3>
                @if($biography)
                    @foreach(explode("\n\n", $biography->bio_en) as $i => $paragraph)
                    <p data-en="{{ $paragraph }}"
                       data-fr="{{ explode("\n\n", $biography->bio_fr)[$i] ?? $paragraph }}">
                        {{ $paragraph }}
                    </p>
                    <a href="#achievements" class="btn" data-lang-en="See Her Achievements" data-lang-fr="Voir Ses Réalisations">Voir Ses Réalisations</a>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ACHIEVEMENTS --}}
@if($achievements->count())
<section class="achievements" id="achievements">
    <div class="container">
        <div class="section-title">
            <h2 data-en="Achievements" data-fr="Réalisations">Achievements</h2>
        </div>
        <div class="achievements-grid">
            @foreach($achievements as $ach)
            <div class="achievement-card">
                <div class="achievement-icon"><i class="{{ $ach->icon }}"></i></div>
                <h3 data-en="{{ $ach->title_en }}" data-fr="{{ $ach->title_fr }}">{{ $ach->title_en }}</h3>
                @if($ach->description_en)
                <p data-en="{{ $ach->description_en }}" data-fr="{{ $ach->description_fr }}">{{ $ach->description_en }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- MUSIC --}}
@if($music->count())
<section class="music" id="music">
    <div class="container">
        <div class="section-title">
            <h2 data-en="Music" data-fr="Musique">Music</h2>
        </div>
        <div class="music-grid">
            @foreach($music as $track)
            <div class="music-card">
                <div class="music-img">
                    @if($track->cover_image)
                        <img src="{{ Storage::url($track->cover_image) }}" alt="{{ $track->title_en }}">
                    @else
                        <div class="no-cover"><i class="fas fa-music"></i></div>
                    @endif
                </div>
                <div class="music-info">
                    <h3 data-en="{{ $track->title_en }}" data-fr="{{ $track->title_fr }}">{{ $track->title_en }}</h3>
                    @if($track->description_en)
                    <p data-en="{{ $track->description_en }}" data-fr="{{ $track->description_fr }}">{{ $track->description_en }}</p>
                    @endif
                    <div class="music-links">
                        @if($track->youtube_url)
                        <a href="{{ $track->youtube_url }}" target="_blank" class="yt"><i class="fab fa-youtube"></i> <span data-en="Listen now" data-fr="Écouter maintenant">Listen now</span></a>
                        @endif
                        @if($track->spotify_url)
                        <a href="{{ $track->spotify_url }}" target="_blank" class="sp"><i class="fab fa-spotify"></i> <span data-en="Listen now" data-fr="Écouter maintenant">Listen now</span></a>
                        @endif
                        @if($track->apple_music_url)
                        <a href="{{ $track->apple_music_url }}" target="_blank" class="am"><i class="fab fa-apple"></i> <span data-en="Listen now" data-fr="Écouter maintenant">Listen now</span></a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- GALLERY --}}
@if($gallery->count())
<section class="media" id="media">
    <div class="container">
        <div class="section-title">
            <h2 data-en="Gallery" data-fr="Galerie">Gallery</h2>
        </div>
        <div class="media-slider">
            <div class="slider-container" id="slider-container">
                @foreach($gallery as $item)
                <div class="slide">
                    <img src="{{ Storage::url($item->image) }}" alt="{{ $item->caption_en }}">
                    @if($item->caption_en || $item->caption_fr)
                    <div class="slide-caption">
                        <h3 data-en="{{ $item->caption_en }}" data-fr="{{ $item->caption_fr }}">{{ $item->caption_en }}</h3>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            <div class="slider-controls">
                <button class="slider-btn" id="prev-btn"><i class="fas fa-chevron-left"></i></button>
                <button class="slider-btn" id="next-btn"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</section>
@endif

{{-- SOCIAL ACCOUNTS --}}
@if($socialLinks->count())
<section class="accounts" id="accounts">
    <div class="container">
        <div class="section-title">
            <h2 data-en="Social Media &amp; Music" data-fr="Réseaux Sociaux &amp; Musique">Social Media &amp; Music</h2>
        </div>
        <div class="accounts-grid">
            @foreach($socialLinks as $link)
            <div class="account-card {{ $link->platform }}">
                <div class="account-icon"><i class="{{ $link->icon }}"></i></div>
                <h3>{{ $link->label_en }}</h3>
                @if($link->description_en)
                <p data-en="{{ $link->description_en }}" data-fr="{{ $link->description_fr }}">{{ $link->description_en }}</p>
                @endif
                @if($link->items->count())
                <ul class="account-links">
                    @foreach($link->items as $item)
                    <li>
                        <a href="{{ $item->url }}" target="_blank">
                            <i class="{{ $item->icon }} song-icon"></i>
                            <span data-en="{{ $item->label_en }}" data-fr="{{ $item->label_fr }}">{{ $item->label_en }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CONTACT / BOOKING --}}
<section class="contact" id="contact">
    <div class="container">
        <div class="section-title">
            <h2 data-en="Contact &amp; Booking" data-fr="Contact &amp; Réservation">Contact &amp; Booking</h2>
        </div>
        <div class="contact-form">
            @if(session('success'))
            <div class="alert-success">
                <span data-en="Thank you {{ session('booked_name') }}! Your booking request has been received. We'll contact you shortly."
                      data-fr="Merci {{ session('booked_name') }} ! Votre demande de réservation a été reçue. Nous vous contacterons sous peu.">
                    Thank you {{ session('booked_name') }}! Your booking request has been received. We'll contact you shortly.
                </span>
            </div>
            @endif
            <form action="{{ route('booking.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label data-en="Full Name" data-fr="Nom Complet">Full Name</label>
                    <input type="text" name="name" required value="{{ old('name') }}">
                    @error('name')<span style="color:red;font-size:.85rem">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label data-en="Email Address" data-fr="Adresse Email">Email Address</label>
                    <input type="email" name="email" required value="{{ old('email') }}">
                    @error('email')<span style="color:red;font-size:.85rem">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label data-en="Phone Number" data-fr="Numéro de Téléphone">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}">
                </div>
                <div class="form-group">
                    <label data-en="Type of Event" data-fr="Type d'Événement">Type of Event</label>
                    <select name="event_type" required>
                        <option value="" data-en="Select an option"    data-fr="Sélectionnez une option">Select an option</option>
                        <option value="concert"        data-en="Concert"        data-fr="Concert">Concert</option>
                        <option value="church-service" data-en="Church Service" data-fr="Culte d'Église">Church Service</option>
                        <option value="conference"     data-en="Conference"     data-fr="Conférence">Conference</option>
                        <option value="wedding"        data-en="Wedding"        data-fr="Mariage">Wedding</option>
                        <option value="other"          data-en="Other"          data-fr="Autre">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label data-en="Message" data-fr="Message">Message</label>
                    <textarea name="message" rows="5" placeholder="Tell us about your event...">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn" data-en="Send Booking Request" data-fr="Envoyer la Demande de Réservation">Send Booking Request</button>
            </form>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-col">
                <h3 data-en="THENELLA Ministries" data-fr="Ministères THENELLA">THENELLA Ministries</h3>
                <p data-en="Spreading the gospel through music, worship, and evangelism. Based in {{ $settings['contact_city'] }}."
                   data-fr="Diffuser l'évangile par la musique, la louange et l'évangélisation. Basé à {{ $settings['contact_city'] }}.">
                   Spreading the gospel through music, worship, and evangelism. Based in {{ $settings['contact_city'] }}.
                </p>
                <div class="social-icons">
                    @foreach($socialLinks as $link)
                    <a href="{{ $link->url }}" target="_blank"><i class="{{ $link->icon }}"></i></a>
                    @endforeach
                </div>
            </div>
            <div class="footer-col">
                <h3 data-en="Quick Links" data-fr="Liens Rapides">Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="#home"         data-en="Home"        data-fr="Accueil">Home</a></li>
                    <li><a href="#biography"    data-en="Biography"   data-fr="Biographie">Biography</a></li>
                    <li><a href="#music"        data-en="Music"       data-fr="Musique">Music</a></li>
                    <li><a href="#contact"      data-en="Contact"     data-fr="Contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3 data-en="Contact Info" data-fr="Informations de Contact">Contact Info</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt"></i> <span>{{ $settings['contact_city'] }}</span></li>
                    <li><i class="fas fa-envelope"></i> {{ $settings['contact_email'] }}</li>
                    <li><i class="fas fa-phone"></i> {{ $settings['contact_phone'] }}</li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p data-en="{{ $settings['footer_text_en'] }}" data-fr="{{ $settings['footer_text_fr'] }}">{{ $settings['footer_text_en'] }}</p>
        </div>
    </div>
</footer>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const header = document.getElementById('header');
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('nav-links');
    let currentLang = localStorage.getItem('thenella_lang') || 'en';

    // Scroll header
    window.addEventListener('scroll', () => header.classList.toggle('scrolled', window.scrollY > 100));

    // Mobile nav
    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            hamburger.innerHTML = navLinks.classList.contains('active') ? '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });
    }
document.querySelectorAll('.nav-links a').forEach(l => l.addEventListener('click', () => {
    navLinks.classList.remove('active');
    hamburger.innerHTML = '<i class="fas fa-bars"></i>';
}));

    // Language switch
    function switchLang(lang) {
        currentLang = lang;
        localStorage.setItem('thenella_lang', lang);
        document.getElementById('lang-en').classList.toggle('active', lang === 'en');
        document.getElementById('lang-fr').classList.toggle('active', lang === 'fr');
        document.querySelectorAll('[data-en]').forEach(el => {
            const text = el.getAttribute('data-' + lang);
            if (!text) return;
            if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') el.placeholder = text;
            else el.textContent = text;
        });
        document.querySelectorAll('option[data-en]').forEach(o => o.textContent = o.getAttribute('data-' + lang));
    }
    document.getElementById('lang-en').addEventListener('click', () => switchLang('en'));
    document.getElementById('lang-fr').addEventListener('click', () => switchLang('fr'));
    switchLang(currentLang);

    // Slider
    @if($gallery->count() > 0)
    const sliderContainer = document.getElementById('slider-container');
    const slides = document.querySelectorAll('.slide');
    let currentSlide = 0;
    function updateSlider() { sliderContainer.style.transform = `translateX(-${currentSlide * 100}%)`; }
    document.getElementById('next-btn')?.addEventListener('click', () => { currentSlide = (currentSlide + 1) % slides.length; updateSlider(); });
    document.getElementById('prev-btn')?.addEventListener('click', () => { currentSlide = (currentSlide - 1 + slides.length) % slides.length; updateSlider(); });
    setInterval(() => { currentSlide = (currentSlide + 1) % slides.length; updateSlider(); }, 5000);
    @endif

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            e.preventDefault();
            const id = a.getAttribute('href');
            if (id === '#') return;
            document.querySelector(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
});
</script>
@endpush
