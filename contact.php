<?php include 'includes/header.php'; ?>

<section class="section">
  <div class="container">

    <div class="section__header reveal">
      <p class="label">Contact</p>
      <h2>Engage With Our Team</h2>
      <p>
        For platform demonstrations, partnership discussions,
        or technical inquiries, reach out to our team.
      </p>
    </div>

    <div style="display:grid; grid-template-columns:1.2fr 1fr; gap:64px;" class="reveal">

      <!-- Contact Form -->
      <form class="card" method="POST" action="">

        <div style="display:flex; flex-direction:column; gap:20px;">

          <div>
            <label class="label">Full Name</label>
            <input type="text" name="name" required class="form-control">
          </div>

          <div>
            <label class="label">Work Email</label>
            <input type="email" name="email" required class="form-control">
          </div>

          <div>
            <label class="label">Organization</label>
            <input type="text" name="organization" class="form-control">
          </div>

          <div>
            <label class="label">Message</label>
            <textarea name="message" rows="4" class="form-control"></textarea>
          </div>

          <button type="submit" class="btn btn--primary btn--large">
            Send Inquiry
          </button>

        </div>

      </form>

      <!-- Contact Details -->
      <div>
        <div class="card">
          <h4>Head Office</h4>
          <p>
            Vitto Technologies Pvt. Ltd.<br>
            Mumbai, India
          </p>

          <hr style="margin:20px 0; border:none; border-top:1px solid var(--border);">

          <h4>Email</h4>
          <p>enterprise@vitto.ai</p>

          <h4 style="margin-top:20px;">Support</h4>
          <p>support@vitto.ai</p>

          <h4 style="margin-top:20px;">Partnerships</h4>
          <p>partnerships@vitto.ai</p>
        </div>
      </div>

    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>