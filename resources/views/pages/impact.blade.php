@extends('layouts.app')

@section('title', 'Impact - Mala Nusa')

@section('content')

<section class="hero-impact">
  
    <img class="hero-impact-image" 
    src="{{ asset('images/third.jpg') }}"
    width="1920"
    height="1080"
    fetchpriority="high" />

    <div class="hero-overlay"></div>
    
    <div class="hero-content animate-scroll">
        <h1 class="hero-title">Warloka, after you leave</h1>
        <p class="hero-description">
            Every visit plants something real a seedling, a story, <br class="desktop-only">
            a morning's income for someone who made your lunch. <br class="desktop-only">
            Here's what that looks like on the ground.
        </p>
    </div>
</section>

<section class="mechanism-section">
    
    <div class="mechanism-header animate-scroll">
      <span class="mechanism-tag">HOW A VISIT WORKS</span>
      <h2 class="mechanism-title">Your booking is the mechanism</h2>
      <p class="mechanism-subtitle">Not a donation, a transaction that's structured differently from the beginning.</p>
    </div>

    <!-- 3-Column Feature Cards -->
    <div class="mechanism-grid">

      <!-- Card 1 -->
      <div class="mechanism-card animate-scroll">
        <div class="card-top">
          <div class="card-icon-box">
            <svg class="card-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="5" width="20" height="14" rx="2"></rect>
              <line x1="2" y1="10" x2="22" y2="10"></line>
            </svg>
          </div>
          {{-- <span class="step-number">01</span> --}}
        </div>
        <h3 class="card-title">You pay once</h3>
        <p class="card-desc">
          A flat rate per person. No hidden service fees, no agency cut taken at the source. The price you see is the price that enters the community.
        </p>
      </div>

      <!-- Card 2 -->
      <div class="mechanism-card animate-scroll">
        <div class="card-top">
          <div class="card-icon-box">
            <svg class="card-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
          </div>
          {{-- <span class="step-number">02</span> --}}
        </div>
        <h3 class="card-title">The community earns directly</h3>
        <p class="card-desc">
          Your guide lives in Warloka. The women who cooked your lunch are members of the village UMKM collective. Their income doesn't pass through a middleman.
        </p>
      </div>

      <!-- Card 3 -->
      <div class="mechanism-card animate-scroll">
        <div class="card-top">
          <div class="card-icon-box">
            <svg class="card-icon" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
              <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
              <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
            </svg>
          </div>
          {{-- <span class="step-number">03</span> --}}
        </div>
        <h3 class="card-title">Something grows back</h3>
        <p class="card-desc">
          Every experience includes mangrove planting with Warloka's coastal conservation community. The seedling you plant will outlast your visit by decades.
        </p>
      </div>

    </div>

  </section>

  <section class="field-stories-section">
    
    <!-- Section Header -->
    <div class="section-header animate-scroll">
      <span class="section-tag">FROM THE FIELD</span>
      <h2 class="section-title">Stories from Warloka Pesisir</h2>
    </div>

    <!-- Alert / Coming Soon Box -->
    <div class="notice-banner animate-scroll">
      <div class="notice-header">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
          <line x1="12" y1="9" x2="12" y2="13"></line>
          <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
        <span>COMING SOON</span>
      </div>
      <div class="notice-body">
        <p class="notice-text">
          Field stories, community profiles, and conservation updates will be published here as Mala Nusa's programs grow. The first articles are in preparation check back, or follow @mala.nusa on Instagram for real-time updates.
        </p>
        <a href="https://www.instagram.com/mala.nusa/" target="_blank" class="notice-btn-follow">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
          </svg>
          Follow Us
        </a>
      </div>
    </div>

    <!-- Story Cards Stream -->
    <div class="story-cards-list">

      @foreach ($stories as $story)
      <article class="story-card {{ $loop->even ? 'reverse' : '' }} animate-scroll">
        <div class="story-card-image">
            <img 
            src="{{ Storage::url($story->image) }}" 
            alt="{{ $story->title }}">
        </div>
        <div class="story-card-content">
          <span class="story-tag">{{ $story->type }}</span>
          <h3 class="story-title">{{ $story->title }}</h3>
          <p class="story-excerpt">
            {{ $story->short_description }}
          </p>
          @if ($story->coming_date)
            <div class="status-badge">Coming · {{ $story->coming_date->format('M Y') }}</div>
          @endif
        </div>
      </article>
      @endforeach
    </div>

  </section>

 <section class="cta-impact-section">
    <div class="cta-impact-inner-container animate-scroll">
      
      <!-- Left Column Text -->
      <div class="cta-impact-left-content">
        <span class="cta-impact-tagline">JOIN THE JOURNEY</span>
        <h2 class="cta-impact-heading">
          Want to be part of <em>the next story?</em>
        </h2>
        <p class="cta-impact-body-text">
          Every experience is an opportunity to visit the community behind these stories not as a spectator, but as someone who plants, walks, and eats there.
        </p>
      </div>

      <!-- Right Column Action Buttons -->
      <div class="cta-impact-right-actions">
        <a href="{{ route('explore') }}" class="cta-impact-btn-full-primary">
          Explore Experiences
          @include('icons.ic_arrow', ['class' => 'ic-arrow-impact'])
        </a>

        <a href="#" class="cta-impact-btn-full-secondary" data-whatsapp-type="impact">
          @include('icons.ic-wa', ['class' => 'ic-wa-impact'])
          Ask via WhatsApp
        </a>
      </div>

    </div>
  </section>

@endsection