@extends('layouts.app')

@section('title', 'Home - Mala Nusa')

@section('content') 

<section class="home-hero">
    <img 
      class="home-hero-image"
      src="{{ asset('images/experience-placeholder.webp') }}"
      width="1920"
      height="1080"
      fetchpriority="high" />

    <div class="home-hero-inner animate-scroll">
        <div class="home-hero-label">FLORES · EAST NUSA TENGGARA · INDONESIA</div>
        <h1>Beyond Komodo. <br> Closer to Communities.</h1>
        <p class="sub">
           Ever wanted to know a place beyond its attractions? Imagine returning home from Flores with more than photographs: with stories, connections and a deeper understanding of the place you visited.
        </p>
        <div class="hero-button">
            <a href="{{ route('explore') }}" class="btn home-btn-primary">
              Find Your Experience 
              <span>@include('icons.ic_arrow', ['class' => 'ic-arrow-hero'])</span>
            </a>
        </div>
    </div>
</section>

<section class="home-why-travel">
  <div class="home-why-travel-container animate-scroll">
    
    <div class="home-why-travel-layout">
      
      <!-- Left Sticky Editorial Statement -->
      <div class="home-why-travel-lead">
        <h2 class="home-why-travel-title">
          There is more to a place than <em>its attractions.</em>
        </h2>
        {{-- <svg class="home-why-travel-contour" viewBox="0 0 220 24" fill="none" aria-hidden="true">
          <path d="M2 16C42 4 74 22 114 12C154 2 182 18 218 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/> --}}
        </svg>
      </div>

      <!-- Right Interactive Typographic Ledger -->
      <div class="home-why-travel-list">
        
        <article class="home-why-travel-item">
          <span class="home-why-travel-index">01</span>
          <div class="home-why-travel-body">
            <h3 class="home-why-travel-question">What do we miss when we travel too fast?</h3>
            <p class="home-why-travel-answer">
              From one photo stop to the next, the stories of the people who live there often get left behind.
            </p>
          </div>
          {{-- <span class="home-why-travel-marker" aria-hidden="true"></span> --}}
        </article>

        <article class="home-why-travel-item">
          <span class="home-why-travel-index">02</span>
          <div class="home-why-travel-body">
            <h3 class="home-why-travel-question">Where does our travel spending go?</h3>
            <p class="home-why-travel-answer">
              A journey can be designed so its economic benefit also reaches the residents who welcome us.
            </p>
          </div>
          {{-- <span class="home-why-travel-marker" aria-hidden="true"></span> --}}
        </article>

        <article class="home-why-travel-item">
          <span class="home-why-travel-index">03</span>
          <div class="home-why-travel-body">
            <h3 class="home-why-travel-question">Can travel help protect the places we love?</h3>
            <p class="home-why-travel-answer">
              Learning first-hand about mangroves and coastal life makes caring for nature feel close rather than distant.
            </p>
          </div>
          {{-- <span class="home-why-travel-marker" aria-hidden="true"></span> --}}
        </article>

      </div>

    </div>

  </div>
</section>

<section class="experiences">
    <div class="container">
        <div class="section-header animate-scroll">
            <h2 class="experience-title">Experiences in Warloka Pesisir</h2>
            <h3 class="experience-second-title">Choose how much time you have</h3>
            <p class="experience-description">
                Every experiences is community-led, community-priced, and genuinely a full day of your trip.
            </p>
        </div>
        <div class="experience-grid">
            @forelse ($experience as $experience)
            <article class="experience-card animate-scroll">
                <div class="card-image">
                  @if ($experience->is_most_booked)
                    <span class="card-badge">
                        <img src="{{ asset('icons/ic-star.svg') }}" alt="star-icon"> 
                        <p>Most Booked</p>
                    </span>
                  @endif
                      <img 
                        src="{{ $experience->coverImage?->image
                        ? Storage::url($experience->coverImage->image)
                        : asset('images/experience-placeholder.jpg') }}"
                        alt="{{ $experience->coverImage->alt_text ?? $experience->title }}"
                        loading="lazy" />
                </div>
                <div class="card-content">
                    <h3>{{ $experience->title }}</h3>
                    <p class="duration">
                        {{ $experience->duration }}
                    </p>
                    <p class="card-description">
                        {{ $experience->short_description }}
                    </p>
                    <div class="card-footer">
                        <div class="price">
                            <strong>Rp {{ number_format($experience->price, 0, ',', '.') }}</strong>
                            <span>/ person</span>
                        </div>
                        <a href="{{ route('explore.show', $experience) }}" class="card-detail-btn">
                            <span>Details</span>
                            <span class="icon-circle">
                                <img class="arrow-icon" src="icons/ic_arrow.svg">
                            </span>
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <p class="experience-description">No featured experiences available yet.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="features-section">
    <div class="features-container">
      
      <!-- Left Header Column -->
      <div class="left-column animate-scroll">
        <h2>Why mala nusa?</h2>
        <h3>Travel that stays where you leave it</h3>
        <p>Every rupiah, every guide, every meal traceable to the community you visited.</p>
      </div>

      <!-- Right Feature List Column -->
      <div class="right-column animate-scroll">
        
        <!-- Feature 1 -->
        <div class="feature-item">
          <div class="feature-icon">
                <img src="icons/ic-compass.svg">
          </div>
          <div class="feature-text">
            <h4>Guides who live there</h4>
            <p>Your guide is a certified resident of Warloka Pesisir, not a contractor hired for the day from Labuan Bajo</p>
          </div>
        </div>

        <!-- Feature 2 -->
        <div class="feature-item">
          <div class="feature-icon">
                <img src="icons/ic-food.svg">
          </div>
          <div class="feature-text">
            <h4>Food from the village</h4>
            <p>Your guide is a certified resident of Warloka Pesisir, not a contractor hired for the day from Labuan Bajo</p>
          </div>
        </div>

        <!-- Feature 3 -->
        <div class="feature-item">
          <div class="feature-icon">
                <img src="icons/ic-plant.svg">
          </div>
          <div class="feature-text">
            <h4>Every visit restores something</h4>
            <p>Each experience includes mangrove planting alongside Warloka's coastal conservation community. You plant a seedling that outlasts your visit by decades.</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <section class="home-impact-section">
    <div class="home-impact-container animate-scroll">
      <span class="home-impact-title">I M P A C T</span>
      <h2 class="home-impact-subtitle">What your visit actually does?</h2>
      <p class="home-impact-description">
        A portion of every booking goes directly to the Warloka village fund, not to a platform, not to an agency. The community earns from the people who visit.<br>
        That's the structure, not the slogan.
      </p>
      <a href="{{ route('impact') }}" class="btn-impact">Read Impact Stories</a>
    </div>
  </section>

  <section class="home-cta-section">
    <div class="home-cta-container animate-scroll">
      <h2 class="home-cta-title">Ready to experience it yourself?</h2>
      <p class="home-cta-description">We're happy to answer your questions first. No commitment needed.</p>
      
      <div class="button-group">
        <a href="{{ route('explore') }}" class="cta-impact-btn-full-primary">See All Experiences</a>
        {{-- <a href="#" class="btn-cta" data-whatsapp-type="experience">Chat on WhatsApp</a> --}}
        <a href="#" class="cta-impact-btn-full-secondary" data-whatsapp-type="impact">
          @include('icons.ic-wa', ['class' => 'ic-wa-impact'])
          Ask via WhatsApp
        </a>
      </div>
    </div>
  </section>
@endsection
