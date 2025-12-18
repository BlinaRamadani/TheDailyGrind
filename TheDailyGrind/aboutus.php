<?php
/*
Template Name: About Us
Template Post Type: page
*/
?>

<?php get_header(); ?>

<!-- ================= ABOUT HERO ================= -->
<section class="bg-gray-50">
  <div class="mx-auto max-w-screen-xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 gap-10 md:grid-cols-2 md:items-center">

      <!-- TEXT -->
      <div>
        <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">
          Empowering the Next Generation of Digital Creators
        </h1>

        <p class="mt-6 text-gray-700 leading-relaxed">
          At <strong>Digital School</strong>, we believe learning technology should be creative, engaging,
          and future-focused. Our goal is to inspire students to think critically, build confidently,
          and turn ideas into real digital products.
        </p>

        <p class="mt-4 text-gray-700 leading-relaxed">
          Through hands-on projects and modern tools, we help learners explore programming,
          design, and digital innovation in a practical and enjoyable way.
        </p>
      </div>

      <!-- IMAGE -->
      <div>
        <img
          src="<?php echo esc_url( get_theme_file_uri('images/aboutus.png') ); ?>"
          alt="About Digital School"
          class="w-full rounded-2xl shadow-lg"
        />
      </div>

    </div>
  </div>
</section>

<!-- ================= MISSION & VALUES ================= -->
<section class="bg-white">
  <div class="mx-auto max-w-screen-xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 gap-8 md:grid-cols-3 text-center">

      <div class="rounded-2xl bg-gray-50 p-6 shadow-sm">
        <h3 class="text-xl font-semibold text-gray-900">Our Mission</h3>
        <p class="mt-3 text-gray-600">
          To provide high-quality digital education that prepares students
          for real-world challenges and future careers.
        </p>
      </div>

      <div class="rounded-2xl bg-gray-50 p-6 shadow-sm">
        <h3 class="text-xl font-semibold text-gray-900">Our Vision</h3>
        <p class="mt-3 text-gray-600">
          A world where every student has the skills and confidence
          to create, innovate, and succeed digitally.
        </p>
      </div>

      <div class="rounded-2xl bg-gray-50 p-6 shadow-sm">
        <h3 class="text-xl font-semibold text-gray-900">Our Values</h3>
        <p class="mt-3 text-gray-600">
          Creativity, curiosity, collaboration, and continuous learning
          guide everything we do.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- ================= CTA ================= -->
<section class="bg-gray-900">
  <div class="mx-auto max-w-screen-xl px-4 py-16 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl font-bold text-white">
      Learn. Create. Innovate.
    </h2>

    <p class="mt-4 text-gray-300 max-w-2xl mx-auto">
      Join Digital School and start building the skills that will shape your future.
    </p>

    <a href="/contact"
       class="inline-block mt-6 rounded-xl bg-white px-8 py-3 font-semibold text-gray-900 hover:bg-gray-100 transition">
      Contact Us
    </a>
  </div>
</section>

<?php get_footer(); ?>
