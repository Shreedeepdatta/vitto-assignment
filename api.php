<?php include 'includes/header.php'; ?>

<!-- ============================= -->
<!-- API Infrastructure -->
<!-- ============================= -->
<section class="section section--white" id="api">
  <div class="container">

    <div class="section__header reveal">
      <p class="label">Developer-First</p>
      <h2>API Infrastructure</h2>
      <p>
        Built for seamless integration with core banking systems,
        credit bureaus, payment gateways, and institutional workflows.
      </p>
    </div>

    <div class="api-timeline">

      <div class="api-line"></div>

      <!-- CARD 1 -->
      <div class="api-card">
        <h4>RESTful Architecture</h4>
        <p>
          Versioned REST endpoints with structured JSON payloads,
          deterministic error responses, and audit-ready metadata.
        </p>
      </div>

      <!-- CARD 2 -->
      <div class="api-card">
        <h4>Webhook Event Streams</h4>
        <p>
          Real-time notifications for underwriting decisions,
          disbursements, delinquency triggers, and repayment confirmations.
        </p>
      </div>

      <!-- CARD 3 -->
      <div class="api-card">
        <h4>Authentication & Security</h4>
        <p>
          Token-based authentication, rate limiting,
          IP restrictions, and encrypted communication
          across all integration touchpoints.
        </p>
      </div>

      <!-- CARD 4 -->
      <div class="api-card">
        <h4>Modular Integration</h4>
        <p>
          Adopt underwriting, collections, or full-stack orchestration
          independently without replacing existing systems.
        </p>
      </div>

    </div>

  </div>
</section>


<!-- ============================= -->
<!-- Integration Capabilities -->
<!-- ============================= -->
<section class="section section--grey">
  <div class="container">

    <div class="section__header">
      <p class="label">Integration Capability</p>
      <h2>Connect Without Rebuilding</h2>
      <p>
        Designed to plug into existing infrastructure rather than replace it.
      </p>
    </div>

    <div class="integration-grid">

      <div class="integration-card">
        <h4>Core Banking Systems</h4>
        <p>
          Secure API integrations allow bidirectional data exchange
          with legacy CBS environments without disrupting
          existing operational workflows.
        </p>
      </div>

      <div class="integration-card">
        <h4>Credit Bureau APIs</h4>
        <p>
          Automated bureau pulls, structured credit data parsing,
          and policy-based eligibility validation
          are handled through governed integration endpoints.
        </p>
      </div>

      <div class="integration-card">
        <h4>Payment Gateways</h4>
        <p>
          Disbursement triggers, repayment confirmations,
          and real-time settlement updates
          are synchronised through event-driven APIs.
        </p>
      </div>

      <div class="integration-card">
        <h4>KYC & Identity Providers</h4>
        <p>
          Aadhaar, PAN, CKYC, and document verification services
          can be orchestrated within underwriting flows
          through modular API connectors.
        </p>
      </div>

      <div class="integration-card">
        <h4>Messaging & Notification Services</h4>
        <p>
          SMS, WhatsApp, email, and call automation systems
          integrate through structured webhook events
          for policy-controlled communication.
        </p>
      </div>

      <div class="integration-card">
        <h4>Modular Adoption</h4>
        <p>
          Underwriting, collections, or full-stack orchestration
          can be deployed independently,
          ensuring minimal disruption during phased rollout.
        </p>
      </div>

    </div>

  </div>
</section>


<!-- ============================= -->
<!-- Documentation CTA -->
<!-- ============================= -->
<section class="section section--white">
  <div class="container" style="text-align: center;">

    <h3 style="margin-bottom: 16px;">Explore the Developer Documentation</h3>
    <p style="max-width: 600px; margin: 0 auto 32px;">
      Comprehensive endpoint references, sample payloads,
      authentication guides, and integration walkthroughs
      are available in the API documentation.
    </p>

    <a href="#" class="btn btn--secondary btn--large">
      View API Documentation
    </a>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
