document.addEventListener('DOMContentLoaded', function() {
  setTimeout(function() {
    var meowText = document.getElementById('meowText');
    if (meowText) {
      meowText.classList.add('show');
    }
  }, 1800);
});
