document.addEventListener("DOMContentLoaded", function () {
  const numberDisplay = document.getElementById("numberDisplay2");
  const toggleIcon = document.getElementById("toggleIcon2");
  const stateText = document.getElementById("stateText2");
  const eyeIcon = toggleIcon.querySelector("i");

  const originalNumber = "53,400";
  const hiddenNumber = "*****";
  let isHidden = false;

  toggleIcon.addEventListener("click", function () {
    if (isHidden) {
      // Show the number
      numberDisplay.textContent = originalNumber;
      numberDisplay.classList.remove("hidden");
      eyeIcon.classList.remove("fa-eye-slash");
      eyeIcon.classList.add("fa-eye");
      stateText.textContent = "Currently visible: Click the eye to hide";
    } else {
      // Hide the number
      numberDisplay.textContent = hiddenNumber;
      numberDisplay.classList.add("hidden");
      eyeIcon.classList.remove("fa-eye");
      eyeIcon.classList.add("fa-eye-slash");
      stateText.textContent = "Currently hidden: Click the eye to show";
    }

    // Toggle the state
    isHidden = !isHidden;

    // Add a subtle animation effect
    toggleIcon.style.transform = "scale(0.95)";
    setTimeout(() => {
      toggleIcon.style.transform = "";
    }, 150);
  });

  // Add a subtle hover effect for the number display
  numberDisplay.addEventListener("mouseenter", function () {
    if (!isHidden) {
      this.style.transform = "translateY(-2px)";
    }
  });

  numberDisplay.addEventListener("mouseleave", function () {
    this.style.transform = "";
  });
});
