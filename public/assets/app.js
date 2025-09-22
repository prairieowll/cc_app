document.addEventListener("DOMContentLoaded", function () {

  document.querySelectorAll(".flash").forEach(function (flash) {
    
    setTimeout(function () {
      flash.classList.add("hidden");

      flash.addEventListener('transitionend', function onEnd() {
        flash.remove();
        flash.removeEventListener('transitionend', onEnd);
      });
    }, 3000);
  });
});