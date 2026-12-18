

<!-- pre-loader -->

<div id="Pre-loader-container">
    <div class="pre-loader-main">
        <div class="pre-loader"></div>
        <img src="images/pre-logo.webp" alt="Trionova Innovations logo" loading="lazy" decoding="async">
    </div>
</div>

<!-- pre-loader -->

<script defer>
      window.addEventListener("load", function () {
    const preloader = document.getElementById("Pre-loader-container");

    preloader.style.opacity = "0";
    preloader.style.transition = "opacity 0.6s ease";
     preloader.style.display = "none";
  });
</script>