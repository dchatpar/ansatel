function toggleBodyScroll(enable) {
    document.body.style.overflow = enable ? "auto" : "hidden";
  }

  function sendOTP() {
    const code = document.getElementById("countryCode").value.trim();
    const mobile = document.getElementById("mobile").value.trim();
    if (  mobile) {
      document.getElementById("otpPopup").classList.add("active");
      toggleBodyScroll(false);
    } else {
      alert("Please enter valid number");
    }
  }

  function verifyOTP() {
    const otp = document.getElementById("otpInput").value.trim();
    if (otp === "123456") {
      document.getElementById("otpPopup").classList.remove("active");
      document.getElementById("successPopup").classList.add("active");
      toggleBodyScroll(false);
      setTimeout(() => {
        toggleBodyScroll(true);
        window.location.href = "register.html";
      }, 1500);
    } else {
      alert("Invalid OTP. Try again.");
    }
  }

  // Wait for DOM to load
document.addEventListener('DOMContentLoaded', function () {
  const otpForm = document.getElementById('otpRequestForm');
  const otpPopup = document.getElementById('otpPopup');
  const mobileInput = document.getElementById('mobile');
  const mobileHidden = document.getElementById('mobileHidden');

  otpForm.addEventListener('submit', function (e) {
    e.preventDefault(); // Stop the form from submitting normally

    // You can validate here or simulate OTP sending
    const mobileNumber = mobileInput.value.trim();

    if (mobileNumber !== "") {
      // Set the hidden mobile input
      mobileHidden.value = mobileNumber;

      // Show the OTP popup
      otpPopup.style.display = "flex"; // Make sure popup uses flex in CSS
    }
  });
});

