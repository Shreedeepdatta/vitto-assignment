<?php include 'includes/header.php'; ?>

<section class="section">
  <div class="container">

    <div class="section__header reveal">
      <p class="label">Get Started</p>
      <h2>Sign Up for Vitto</h2>
      <p>
        Experience the power of AI-native lending automation.
        Complete the form below to get started. Our team will reach out to you shortly.
      </p>
    </div>

    <div class="reveal" style="max-width: 600px; margin: 0 auto;">

      <form class="card" method="POST" action="">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            echo '<div style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 4px; border: 1px solid #c3e6cb;">
                    Thank you for signing up! Our team will contact you soon.
                  </div>';
        }
        ?>

        <div style="display:flex; flex-direction:column; gap:24px;">

          <!-- Email with Verification Stub -->
          <div>
            <label class="label">Work Email</label>
            <div style="display: flex; gap: 10px;">
              <input type="email" name="email" required class="form-control" placeholder="name@company.com" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: var(--radius-sm);">
              <button type="button" class="btn btn--outline" style="padding: 12px 20px; font-size: 0.9rem;" onclick="alert('Verification code sent to email (Demo)');">
                Verify
              </button>
            </div>
          </div>

          <!-- Phone with Verification Stub -->
          <div>
            <label class="label">Phone Number</label>
            <div style="display: flex; gap: 10px;">
              <input type="tel" name="phone" required class="form-control" placeholder="+91 98765 43210" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: var(--radius-sm);">
              <button type="button" class="btn btn--outline" style="padding: 12px 20px; font-size: 0.9rem;" onclick="alert('OTP sent to phone (Demo)');">
                Verify
              </button>
            </div>
          </div>

          <!-- Basic Details -->
          <div>
            <label class="label">Full Name</label>
            <input type="text" name="fullname" required class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: var(--radius-sm);">
          </div>

          <div>
            <label class="label">Organization Name</label>
            <input type="text" name="organization" required class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: var(--radius-sm);">
          </div>

          <div>
            <label class="label">Organization Type</label>
            <select name="org_type" class="form-control" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: var(--radius-sm); background-color: var(--white);">
              <option value="">Select Type...</option>
              <option value="Bank">Bank</option>
              <option value="NBFC">NBFC</option>
              <option value="Fintech">Fintech</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <button type="submit" class="btn btn--primary btn--large" style="margin-top: 10px;">
            Submit Application
          </button>

        </div>
      </form>

    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>