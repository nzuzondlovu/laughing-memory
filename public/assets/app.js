// client-side validation enhancements
document.addEventListener("DOMContentLoaded", function () {
  var form = document.getElementById("contactForm");
  if (!form) return;

  form.addEventListener(
    "submit",
    function (e) {
      // Use HTML5 constraint validation as first pass
      if (!form.checkValidity()) {
        form.classList.add("was-validated");
        e.preventDefault();
        e.stopPropagation();
      }
    },
    false
  );
});
