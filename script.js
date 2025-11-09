// Basic client-side validation using jQuery
$(function() {
  $("#registerForm").on("submit", function(e) {
    const fullname = $("#fullname").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();
    const course = $("#course").val().trim();
    const address = $("#address").val().trim();

    if (!fullname || !email || !phone || !course || !address) {
      alert("Please fill in all required fields.");
      e.preventDefault();
      return;
    }

    if (phone.length !== 10 || isNaN(phone)) {
      alert("Enter a valid 10-digit phone number.");
      e.preventDefault();
      return;
    }

    // Allow form to submit to submit.php
  });
});
