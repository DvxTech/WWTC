(function ($, Drupal, once) {
  Drupal.behaviors.multiTransitionSlider = {
    attach: function (context, settings) {
      const sliderElements = once('multi-transition-slider', '.slider', context);
      if (!sliderElements.length) return;

      const $slider = $(sliderElements);
      const slides = $slider.find('.slide').toArray();
      const $nextBtn = $slider.find('#nextSlide');
      const $prevBtn = $slider.find('#prevSlide');
      const $counter = $slider.find('#slideCounter');
      const $dotsContainer = $slider.find('#sliderDots');

      let current = 0;
      let interval = setInterval(showNextSlide, 4500);
      let dots = [];

      function createDots() {
        for (let i = 0; i < slides.length; i++) {
          const $dot = $('<button></button>');
          if (i === 0) $dot.addClass('active');
          $dot.on('click', function () {
            clearInterval(interval);
            showSlide(i);
          });
          $dotsContainer.append($dot);
          dots.push($dot);
        }
      }

      function updateDots() {
        dots.forEach(($dot, i) => {
          $dot.toggleClass('active', i === current);
        });
      }

      function updateCounter() {
        $counter.text((current + 1) + ' / ' + slides.length);
      }

      function showSlide(index) {
        slides[current].classList.remove('active');
        current = (index + slides.length) % slides.length;
        slides[current].classList.add('active');
        updateCounter();
        updateDots();
      }

      function showNextSlide() {
        showSlide(current + 1);
      }

      function showPrevSlide() {
        showSlide(current - 1);
      }

      $nextBtn.on('click', function () {
        clearInterval(interval);
        showNextSlide();
      });

      $prevBtn.on('click', function () {
        clearInterval(interval);
        showPrevSlide();
      });

      createDots();
      updateCounter();
    }
  };

  Drupal.behaviors.testimonialSlider = {
    attach: function (context, settings) {
      const testimonialSliders = once('testimonial-slider', '.testimonial-slider', context);

      testimonialSliders.forEach(function (sliderEl) {
        const $slider = $(sliderEl);
        const slides = $slider.find('.testimonial-slide').toArray();
        const $nextBtn = $slider.find('.nextTestimonial');
        const $prevBtn = $slider.find('.prevTestimonial');
        const $counter = $slider.find('.testimonialCounter');
        const $dotsContainer = $slider.find('.testimonialDots');

        let current = 0;
        let interval = setInterval(showNextSlide, 5000);
        let dots = [];

        function createDots() {
          for (let i = 0; i < slides.length; i++) {
            const $dot = $('<button type="button" class="dot"></button>');
            if (i === 0) $dot.addClass('active');
            $dot.on('click', function () {
              clearInterval(interval);
              showSlide(i);
            });
            $dotsContainer.append($dot);
            dots.push($dot);
          }
        }

        function updateDots() {
          dots.forEach(($dot, i) => {
            $dot.toggleClass('active', i === current);
          });
        }

        function updateCounter() {
          if ($counter.length) {
            $counter.text((current + 1) + ' / ' + slides.length);
          }
        }

        function showSlide(index) {
          slides[current].classList.remove('active');
          current = (index + slides.length) % slides.length;
          slides[current].classList.add('active');
          updateCounter();
          updateDots();
        }

        function showNextSlide() {
          showSlide(current + 1);
        }

        function showPrevSlide() {
          showSlide(current - 1);
        }

        if ($nextBtn.length) {
          $nextBtn.on('click', function () {
            clearInterval(interval);
            showNextSlide();
          });
        }

        if ($prevBtn.length) {
          $prevBtn.on('click', function () {
            clearInterval(interval);
            showPrevSlide();
          });
        }

        createDots();
        updateCounter();
      });
    }
  };

  Drupal.behaviors.PackageStatus = {
    attach: function (context, settings) {
      // Use Drupal's once() function to ensure it runs once per element
      $(once('PackageStatus', '.packages-item', context)).each(function () {
        var $package = $(this);
        var statusText = $package.find('.field--name-field-status').text().trim();
        if (statusText.toLowerCase() == 'coming soon') {
          console.log(statusText.toLowerCase());
          var $button = $package.find('.button--add-to-cart');
          var $button_1 = $package.find('.button--go-to-cart');
          $button.text('Coming Soon').attr('value','Coming Soon').addClass('button--disabled').attr('disabled', true).css('pointer-event', 'none');
          $button_1.text('Coming Soon').attr('value','Coming Soon').addClass('button--disabled').attr('disabled', true).css('pointer-event', 'none');
        }
        if (statusText.toLowerCase() == 'customize') {
          console.log(statusText.toLowerCase());
          var $button = $package.find('.button--add-to-cart');
          var $button_1 = $package.find('.button--go-to-cart');
          $button.text('Customize').attr('value','Customize').addClass('button--disabled').attr('disabled', true).css('pointer-event', 'none');
          $button_1.text('Customize').attr('value','Customize').addClass('button--disabled').attr('disabled', true).css('pointer-event', 'none');
        }
      });
    },
  };

})(jQuery, Drupal, once);
