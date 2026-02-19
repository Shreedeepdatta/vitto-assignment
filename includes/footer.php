  <!-- Footer -->
  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer__inner">
        <div class="footer__brand">
          <div class="footer__logo">
            <img src="assets/images/vitto-logo.png" alt="Vitto Logo" height="32">
            Vitto<span style="color: #3B5298;">.</span>
          </div>
          <p>AI-native digital credit infrastructure for regulated lending institutions.</p>
        </div>

        <div class="footer__col">
          <h5>Platform</h5>
          <a href="#platform">Architecture</a>
          <a href="#solutions">Solutions</a>
          <a href="#intelligence">AI Intelligence</a>
          <a href="#">API Documentation</a>
        </div>

        <div class="footer__col">
          <h5>Company</h5>
          <a href="#">About</a>
          <a href="#">Careers</a>
          <a href="#insights">Insights</a>
          <a href="#contact">Contact</a>
        </div>

        <div class="footer__col">
          <h5>Legal</h5>
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Service</a>
          <a href="#">Security</a>
          <a href="#">Compliance</a>
        </div>
      </div>

      <div class="footer__bottom">
        <span>&copy; <?php echo date('Y'); ?> Vitto. All rights reserved.</span>
        <a href="mailto:contact@vitto.ai">contact@vitto.ai</a>
      </div>
    </div>
  </footer>

    <!-- Scripts -->
  <script src="assets/js/main.js"></script>
  <script>
document.addEventListener("DOMContentLoaded", function () {

  const cards = document.querySelectorAll(".stack-card");

  cards.forEach(card => {
    const btn = card.querySelector(".stack-toggle");

    btn.addEventListener("click", function () {
      card.classList.toggle("active");

      btn.textContent = card.classList.contains("active")
        ? "Read Less"
        : "Read More";
    });
  });

});
</script>

  <script>
document.addEventListener("DOMContentLoaded", function () {

  const items = document.querySelectorAll(".timeline-item");

  items.forEach(item => {
    const btn = item.querySelector(".timeline-toggle");

    btn.addEventListener("click", function () {
      item.classList.toggle("active");

      btn.textContent = item.classList.contains("active")
        ? "Read Less"
        : "Read More";
    });
  });

});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

  const cards = document.querySelectorAll(".agent-card");

  cards.forEach(card => {
    const btn = card.querySelector(".agent-toggle");

    btn.addEventListener("click", function () {
      card.classList.toggle("active");

      btn.textContent = card.classList.contains("active")
        ? "Read Less"
        : "Read More";
    });
  });

});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

  const verifyButtons = document.querySelectorAll(".verify-btn");

  verifyButtons.forEach(button => {
    button.addEventListener("click", function () {

      const targetId = this.dataset.target;
      const otpSection = document.getElementById(targetId);

      const input = this.parentElement.querySelector("input");

      if (!validateInput(input)) {
        return;
      }

      otpSection.style.display = "flex";
      startTimer(otpSection);
    });
  });

  function validateInput(input) {
    const value = input.value.trim();

    // Remove old error if exists
    input.classList.remove("input-error");

    if (!value) {
      showError(input, "This field cannot be empty.");
      return false;
    }

    // Email validation
    if (input.type === "email") {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(value)) {
        showError(input, "Enter a valid email address.");
        return false;
      }
    }

    // Phone validation (basic 10 digit check)
    if (input.type === "tel") {
      const phoneRegex = /^[0-9]{10}$/;
      if (!phoneRegex.test(value)) {
        showError(input, "Enter a valid 10-digit phone number.");
        return false;
      }
    }

    return true;
  }

  function showError(input, message) {
    input.classList.add("input-error");

    let errorText = document.createElement("div");
    errorText.className = "input-error-text";
    errorText.textContent = message;

    input.parentElement.parentElement.appendChild(errorText);

    setTimeout(() => {
      errorText.remove();
    }, 3000);
  }

  function startTimer(section) {
    const resendBtn = section.querySelector(".resend-btn");
    const timerText = section.querySelector(".otp-timer");

    let timeLeft = 40;

    resendBtn.disabled = true;
    timerText.textContent = `Resend in ${timeLeft}s`;

    const countdown = setInterval(() => {
      timeLeft--;
      timerText.textContent = `Resend in ${timeLeft}s`;

      if (timeLeft <= 0) {
        clearInterval(countdown);
        resendBtn.disabled = false;
        timerText.textContent = "";
      }
    }, 1000);

    resendBtn.onclick = function () {
      startTimer(section);
    };
  }

});
</script>

  </body>
</html>
