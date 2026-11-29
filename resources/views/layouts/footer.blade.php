<footer class="site-footer">
    <div class="footer-container">
      
      <!-- Brand Logo & Short Desc -->
      <div class="footer-brand">
        <a href="{{ route('home') }}" class="footer-logo">
          <img
          src="{{ asset('images/logo-white.png') }}"
          alt="Mala Nusa" />
        </a>
        <span class="footer-tagline">Travel · Empower · Restore</span>
        <p class="footer-description">
          Regenerative travel in Warloka Pesisir, West Flores. Community-led. Conservation-integrated. Honestly priced.
        </p>
      </div>

      <!-- Navigation Links -->
      <div class="footer-links-col">
        <h4 class="footer-col-title">Links</h4>
        <ul class="footer-links">
          <li><a href="/about">About</a></li>
          <li><a href="/explore">Explore</a></li>
          <li><a href="/impact">Impact</a></li>
          <li><a href>Contact</a></li>
        </ul>
      </div>

      <div class="footer-links-col">
        <h4 class="footer-col-title right">Experiences</h4>
        <ul class="footer-links">
          @forelse ($footerExperiences as $experience)
            <li><a href="{{ url('/explore/' . $experience->slug) }}">
              {{ $experience->title }}
            </a></li>
          @empty
            <li>New experiences coming soon.</li>
          @endforelse
        </ul>
      </div>

      <!-- Based In & Contact Info -->
      <div class="footer-contact-group">
        <div>
          <h4 class="footer-col-title">Based In</h4>
          <p class="contact-info-text">Labuan Bajo, Manggarai Barat, NTT</p>
        </div>

        <div>
          <h4 class="footer-col-title">Contact Us</h4>
          <div class="footer-contact-list">
            <!-- WhatsApp -->
            <a href="#" class="footer-contact-item" data-whatsapp-type="contact">
              @include('icons.ic-wa', ['class' => 'footer-contact-icon-wa'])
              +62 811 3827 431
            </a>

            <!-- Email -->
            <a href="mailto:admin@malanusa.id" class="footer-contact-item">
              @include('icons.ic-mail', ['class' => 'footer-contact-icon'])
              admin@malanusa.id
            </a>
          </div>
        </div>

        <div class="footer-follow-us">
          <h4 class="footer-col-title">Follow Us</h4>
          <a href="https://www.instagram.com/mala.nusa/" 
          class="footer-contact-item"
          target="_blank"
          rel="noopener noreferrer">
            @include('icons.ic-instagram', ['class' => 'footer-contact-icon-wa'])
          </a>
        </div>
      </div> 
    </div>
    <div class="footer-copyright">
        <p>
            &copy; {{ now()->year }} Mala Nusa. All rights reserved.
        </p>
    </div>
  </footer>