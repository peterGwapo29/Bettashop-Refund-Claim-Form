<?php

require_once "../includes/config.inc.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Help & Support</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --blue-deep:   #0a2540;
      --blue-mid:    #0e4f7a;
      --blue-light:  #1a8fc1;
      --teal:        #00b5a3;
      --teal-light:  #e0f7f5;
      --sand:        #f5f0e8;
      --text:        #1c2b3a;
      --muted:       #5a7080;
      --border:      #ccdde8;
      --error:       #c0392b;
      --radius:      10px;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background: var(--sand);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* ── Header ── */
    header {
      background: linear-gradient(135deg, var(--blue-deep) 0%, var(--blue-mid) 60%, var(--blue-light) 100%);
      color: #fff;
      padding: 28px 24px 32px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    header::before {
      content: "";
      position: absolute;
      bottom: -1px; left: 0; right: 0;
      height: 36px;
      background: var(--sand);
      clip-path: ellipse(55% 100% at 50% 100%);
    }
    header .fish-icon { font-size: 2.4rem; display: block; margin-bottom: 6px; }
    header h1 { font-size: 1.6rem; font-weight: 700; letter-spacing: -0.3px; }
    header p  { margin-top: 6px; opacity: 0.85; font-size: 0.93rem; }

    /* ── Policy banner ── */
    .policy-banner {
      background: var(--teal-light);
      border-left: 4px solid var(--teal);
      border-radius: var(--radius);
      padding: 14px 18px;
      font-size: 0.88rem;
      color: #064f47;
      margin-bottom: 20px;
      line-height: 1.55;
    }
    .policy-banner strong { display: block; margin-bottom: 4px; font-size: 0.92rem; }

    /* ── Progress steps ── */
    .steps-bar {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0;
      margin-bottom: 20px;
    }
    .step-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
    }
    .step-circle {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      border: 2px solid var(--border);
      background: #fff;
      color: var(--muted);
      font-size: 0.85rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all .2s;
    }
    .step-label {
      font-size: 0.72rem;
      font-weight: 600;
      color: var(--muted);
      letter-spacing: 0.03em;
      transition: color .2s;
    }
    .step-item.active .step-circle {
      background: var(--blue-light);
      border-color: var(--blue-light);
      color: #fff;
    }
    .step-item.active .step-label { color: var(--blue-light); }
    .step-item.done .step-circle {
      background: var(--teal);
      border-color: var(--teal);
      color: #fff;
    }
    .step-item.done .step-label { color: var(--teal); }
    .step-line {
      flex: 1;
      height: 2px;
      background: var(--border);
      min-width: 40px;
      max-width: 80px;
      margin-bottom: 22px;
      transition: background .2s;
    }
    .step-line.done { background: var(--teal); }

    /* ── Main layout ── */
    main {
      flex: 1;
      max-width: 660px;
      width: 100%;
      margin: 32px auto;
      padding: 0 16px 48px;
    }

    /* ── Card ── */
    .card {
      background: #fff;
      border-radius: var(--radius);
      box-shadow: 0 2px 18px rgba(10,37,64,.09);
      padding: 32px 36px;
    }
    @media (max-width: 520px) { .card { padding: 24px 20px; } }

    /* ── Section headings ── */
    .section-label {
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--blue-light);
      margin: 28px 0 14px;
    }
    .section-label:first-child { margin-top: 0; }
    .divider {
      border: none;
      border-top: 1px solid var(--border);
      margin: 24px 0 0;
    }

    /* ── Form elements ── */
    .field { margin-bottom: 18px; }
    label {
      display: block;
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 5px;
      color: var(--text);
    }
    label .req { color: var(--error); margin-left: 2px; }
    label .hint {
      font-weight: 400;
      color: var(--muted);
      font-size: 0.8rem;
      margin-left: 6px;
    }

    input[type="text"],
    input[type="email"],
    input[type="number"],
    input[type="date"],
    select,
    textarea {
      width: 100%;
      padding: 10px 13px;
      border: 1.5px solid var(--border);
      border-radius: 7px;
      font-size: 0.93rem;
      font-family: inherit;
      color: var(--text);
      background: #fff;
      transition: border-color .15s, box-shadow .15s;
      appearance: none;
    }
    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: var(--blue-light);
      box-shadow: 0 0 0 3px rgba(26,143,193,.15);
    }
    input.invalid, select.invalid, textarea.invalid {
      border-color: var(--error);
      box-shadow: 0 0 0 3px rgba(192,57,43,.12);
    }
    .field-error {
      color: var(--error);
      font-size: 0.78rem;
      margin-top: 4px;
      display: none;
    }
    .field-error.visible { display: block; }

    textarea { resize: vertical; min-height: 110px; }

    select {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%235a7080' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
      padding-right: 34px;
    }

    .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    @media (max-width: 440px) { .row-2 { grid-template-columns: 1fr; } }

    /* ── Stage 1/2 specific ── */
    .stage-intro {
      font-size: 0.88rem;
      color: var(--muted);
      margin-bottom: 20px;
      line-height: 1.55;
    }

    /* ── OTP ── */
    .otp-sent-msg {
      font-size: 0.9rem;
      color: var(--text);
      margin-bottom: 14px;
      line-height: 1.5;
    }
    .demo-notice {
      background: #fff8e1;
      border: 1.5px solid #f0c040;
      border-radius: 7px;
      padding: 10px 14px;
      font-size: 0.83rem;
      color: #5a4400;
      margin-bottom: 20px;
      line-height: 1.5;
    }
    .otp-inputs {
      display: flex;
      gap: 10px;
      justify-content: center;
      margin-bottom: 8px;
    }
    .otp-digit {
      width: 48px !important;
      height: 58px !important;
      padding: 0 !important;
      text-align: center;
      font-size: 1.5rem !important;
      font-weight: 700;
      letter-spacing: 0;
      border-radius: 8px !important;
    }
    @media (max-width: 380px) {
      .otp-digit { width: 40px !important; height: 50px !important; font-size: 1.25rem !important; }
      .otp-inputs { gap: 7px; }
    }
    .otp-actions {
      text-align: center;
      margin-top: 16px;
      font-size: 0.84rem;
      color: var(--muted);
    }
    .otp-actions a { color: var(--blue-light); text-decoration: underline; cursor: pointer; }
    .otp-sep { margin: 0 8px; }

    /* ── Verified badge ── */
    .verified-badge {
      display: flex;
      align-items: center;
      gap: 8px;
      background: var(--teal-light);
      border: 1.5px solid var(--teal);
      border-radius: 7px;
      padding: 9px 14px;
      font-size: 0.86rem;
      color: #064f47;
      margin-bottom: 20px;
    }
    .verified-tag {
      margin-left: auto;
      background: var(--teal);
      color: #fff;
      font-size: 0.73rem;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 12px;
      letter-spacing: 0.03em;
    }

    /* ── SKU checkbox list ── */
    .sku-box {
      border: 1.5px solid var(--border);
      border-radius: 7px;
      padding: 4px 0;
      background: #fff;
      transition: border-color .15s, box-shadow .15s;
      max-height: 200px;
      overflow-y: auto;
    }
    .sku-box.invalid {
      border-color: var(--error);
      box-shadow: 0 0 0 3px rgba(192,57,43,.12);
    }
    .sku-placeholder {
      padding: 10px 13px;
      font-size: 0.88rem;
      color: var(--muted);
      font-style: italic;
    }
    .sku-option {
      padding: 0;
    }
    .sku-label {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 9px 13px;
      font-size: 0.88rem;
      font-weight: 400;
      color: var(--text);
      cursor: pointer;
      transition: background .1s;
      margin-bottom: 0;
    }
    .sku-label:hover { background: #f0f8fd; }
    .sku-label input[type="checkbox"] {
      width: 16px;
      height: 16px;
      flex-shrink: 0;
      accent-color: var(--teal);
      cursor: pointer;
    }
    .sku-label.idk-label {
      font-weight: 600;
      color: var(--muted);
      font-style: italic;
    }
    .sku-divider {
      border: none;
      border-top: 1px solid var(--border);
      margin: 2px 0;
    }

    /* ── File upload ── */
    .file-drop {
      border: 2px dashed var(--border);
      border-radius: 7px;
      padding: 22px;
      text-align: center;
      cursor: pointer;
      transition: border-color .15s, background .15s;
      position: relative;
    }
    .file-drop:hover, .file-drop.dragover {
      border-color: var(--blue-light);
      background: #f0f8fd;
    }
    .file-drop input[type="file"] {
      position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
    }
    .file-drop .upload-icon { font-size: 1.8rem; display: block; margin-bottom: 6px; }
    .file-drop p { font-size: 0.85rem; color: var(--muted); }
    .file-drop p strong { color: var(--blue-light); }
    .file-list { margin-top: 10px; font-size: 0.82rem; color: var(--muted); }
    .file-list span {
      display: inline-flex; align-items: center; gap: 5px;
      background: #eef5fb; border-radius: 4px;
      padding: 3px 8px; margin: 3px 3px 0 0;
    }
    .file-list button {
      background: none; border: none; cursor: pointer;
      color: var(--error); font-size: 0.85rem; padding: 0; line-height: 1;
    }

    /* ── Checkbox ── */
    .check-field {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-top: 20px;
    }
    .check-field input[type="checkbox"] {
      width: 17px; height: 17px; flex-shrink: 0;
      accent-color: var(--teal);
      margin-top: 1px; cursor: pointer;
    }
    .check-field label {
      font-size: 0.83rem; font-weight: 400;
      color: var(--muted); cursor: pointer; margin: 0;
    }
    .check-field label a { color: var(--blue-light); text-decoration: underline; }

    /* ── Buttons ── */
    .btn-submit {
      display: block;
      width: 100%;
      margin-top: 26px;
      padding: 14px;
      background: linear-gradient(135deg, var(--teal) 0%, var(--blue-light) 100%);
      color: #fff;
      font-size: 1rem;
      font-weight: 700;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      letter-spacing: 0.02em;
      transition: opacity .15s, transform .1s;
      box-shadow: 0 3px 12px rgba(0,181,163,.3);
    }
    .btn-submit:hover { opacity: .92; }
    .btn-submit:active { transform: scale(.985); }

    /* ── Confirmation screen ── */
    #confirmation {
      display: none;
      text-align: center;
      padding: 12px 0 4px;
    }
    #confirmation .check-circle {
      width: 72px; height: 72px;
      background: var(--teal-light);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 2.2rem;
      margin: 0 auto 20px;
    }
    #confirmation h2 { font-size: 1.4rem; color: var(--blue-deep); margin-bottom: 10px; }
    #confirmation p  { color: var(--muted); font-size: 0.92rem; line-height: 1.6; margin-bottom: 8px; }
    #confirmation .ref-number {
      display: inline-block;
      background: var(--teal-light);
      color: #064f47;
      font-weight: 700;
      font-size: 1rem;
      padding: 6px 18px;
      border-radius: 20px;
      margin: 10px 0 18px;
      letter-spacing: 0.05em;
    }
    .btn-new {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 26px;
      background: var(--blue-deep);
      color: #fff;
      border: none;
      border-radius: 7px;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      transition: opacity .15s;
    }
    .btn-new:hover { opacity: .85; }

    /* ── Footer ── */
    footer {
      text-align: center;
      padding: 18px 16px;
      font-size: 0.78rem;
      color: var(--muted);
    }
    footer a { color: var(--blue-light); text-decoration: none; }
  </style>
</head>
<body>

<header style="height: 250px;">
<div class="logoitems">
    <img src="/resources/img/logo.png" alt="betta bud logo" id="navlogo" class="navlogo" style="width: 50px;">
    <h1 id="menu" style="font: arial;" >The Betta Shop</h1>
</div>
<br>
  <h1>Help & Support</h1>
  <p>Let's work together to resolve an issue with your order.</p>
</header>

<main>

  <div class="policy-banner" style="">
        <strong>DOA Policy</strong>
    <p>To ensure your request is processed swiftly, please ensure you have read and understand our Refund & Returns Policy before submitting a claim.</p>
  </div>

  <!-- ── Progress Steps ── -->
  <div class="steps-bar">
    <div class="step-item active" id="stepItem1">
      <div class="step-circle">1</div>
      <div class="step-label">Email</div>
    </div>
    <div class="step-line" id="stepLine1"></div>
    <div class="step-item" id="stepItem2">
      <div class="step-circle">2</div>
      <div class="step-label">Verify</div>
    </div>
    <div class="step-line" id="stepLine2"></div>
    <div class="step-item" id="stepItem3">
      <div class="step-circle">3</div>
      <div class="step-label">Submit</div>
    </div>
  </div>

  <div class="card">

    <!-- ── Stage 1: Email Entry ── -->
    <div id="stage-email">
      <p class="section-label">Verify your email to begin</p>
      <p class="stage-intro">We'll send a 6-digit code to confirm your identity and look up your past orders.</p>
      <div class="field">
        <label for="emailInput">Email address <span class="req">*</span></label>
        <input type="email" id="emailInput" name="emailInput" autocomplete="email" placeholder="jane@example.com" />
        <div class="field-error" id="err-emailInput">Please enter a valid email address.</div>
      </div>
      <button type="button" class="btn-submit" id="btnSendCode">Send Verification Code</button>
    </div>

    <!-- ── Stage 2: OTP ── -->
    <div id="stage-otp" style="display:none">
      <p class="section-label">Enter verification code</p>
      <p class="otp-sent-msg">A 6-digit code was sent to <strong id="otpEmailDisplay"></strong></p>
      <div class="demo-notice" id="demoCodeNotice"></div>
      <div class="otp-inputs" id="otpInputs">
        <input class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="one-time-code" />
        <input class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" />
        <input class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" />
        <input class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" />
        <input class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" />
        <input class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" />
      </div>
      <div class="field-error" id="err-otp" style="text-align:center;margin-bottom:4px;">Incorrect code — please try again.</div>
      <button type="button" class="btn-submit" id="btnVerify">Verify</button>
      <div class="otp-actions">
        <a href="#" id="btnResend">Resend code</a>
        <span class="otp-sep">·</span>
        <a href="#" id="btnChangeEmail">Change email</a>
      </div>
    </div>

    <!-- ── Stage 3: Full Form ── -->
    <div id="stage-form" style="display:none">

      <div class="verified-badge">
        <span>✉️</span>
        <span id="verifiedEmailDisplay" style="font-weight:600;"></span>
        <span class="verified-tag">✓ Verified</span>
      </div>

      <form id="doaForm" novalidate>

        <p class="section-label">Your Details</p>

        <div class="row-2">
          <div class="field">
            <label for="firstName">First name <span class="req">*</span></label>
            <input type="text" id="firstName" name="firstName" autocomplete="given-name" placeholder="Jane" />
            <div class="field-error" id="err-firstName">Please enter your first name.</div>
          </div>
          <div class="field">
            <label for="lastName">Last name <span class="req">*</span></label>
            <input type="text" id="lastName" name="lastName" autocomplete="family-name" placeholder="Smith" />
            <div class="field-error" id="err-lastName">Please enter your last name.</div>
          </div>
        </div>

        <hr class="divider" />
        <p class="section-label">Order Information</p>

        <div class="row-2">
          <div class="field">
            <label for="orderNumber">Order <span class="req">*</span></label>
            <select id="orderNumber" name="orderNumber">
              <option value="">— Select your order —</option>
              <!-- Populated from database based on verified email -->
              <option value="ORD-10482">ORD-10482 — May 15, 2026</option>
              <option value="ORD-10391">ORD-10391 — Apr 28, 2026</option>
              <option value="ORD-10307">ORD-10307 — Apr 10, 2026</option>
            </select>
            <div class="field-error" id="err-orderNumber">Please select your order.</div>
          </div>
          <div class="field">
            <label for="deliveryDate">Delivery date <span class="req">*</span></label>
            <input type="date" id="deliveryDate" name="deliveryDate" />
            <div class="field-error" id="err-deliveryDate">Please select the delivery date.</div>
          </div>
        </div>

        <hr class="divider" />
        <p class="section-label">DOA Details</p>

        <div class="field">
          <label>Fish SKU(s) <span class="req">*</span> <span class="hint">Select all affected items</span></label>
          <div class="sku-box" id="skuBox">
            <div class="sku-placeholder">Select an order above to see items</div>
          </div>
          <div class="field-error" id="err-fishSku">Please select at least one SKU or "I don't know".</div>
        </div>

        <div class="row-2">
          <div class="field">
            <label for="doaCount">Number of DOA fish <span class="req">*</span></label>
            <input type="number" id="doaCount" name="doaCount" min="1" max="999" placeholder="1" />
            <div class="field-error" id="err-doaCount">Please enter a valid quantity (1 or more).</div>
          </div>
          <div class="field">
            <label for="resolution">Preferred resolution <span class="req">*</span></label>
            <select id="resolution" name="resolution">
              <option value="">— Select —</option>
              <option value="store-credit">Store credit</option>
              <option value="replacement">Replacement fish</option>
              <option value="other">Other (please specify)</option>
            </select>
            <div class="field-error" id="err-resolution">Please select your preferred resolution.</div>
          </div>
        </div>

        <div class="field" id="resolutionOtherField" style="display:none">
          <label for="resolutionOther">Please specify <span class="req">*</span></label>
          <input type="text" id="resolutionOther" name="resolutionOther" placeholder="Describe your preferred resolution…" />
          <div class="field-error" id="err-resolutionOther">Please describe your preferred resolution.</div>
        </div>

        <div class="field">
          <label for="description">
            Description <span class="req">*</span>
            <span class="hint">What did you observe on arrival?</span>
          </label>
          <textarea id="description" name="description" placeholder="e.g. Bag arrived cold, fish was motionless at the bottom. Water appeared clear with no visible injury."></textarea>
          <div class="field-error" id="err-description">Please provide a brief description.</div>
        </div>

        <div class="field">
          <label>Photos <span class="hint">Required — fish in unopened bag</span></label>
          <div class="file-drop" id="fileDrop">
            <input type="file" id="photos" name="photos" accept="image/*" multiple />
            <span class="upload-icon">📷</span>
            <p><strong>Click to upload</strong> or drag &amp; drop</p>
            <p>JPG, PNG, HEIC — up to 10 MB each</p>
          </div>
          <div class="file-list" id="fileList"></div>
        </div>

        <div class="check-field">
          <input type="checkbox" id="policyAck" name="policyAck" />
          <label for="policyAck">
            I confirm the fish arrived dead and that this claim is being submitted within 24 hours of delivery. I agree to the
            <a href="#" onclick="return false;">DOA policy terms</a>.
          </label>
        </div>
        <div class="field-error" id="err-policyAck" style="margin-top:6px;">You must acknowledge the DOA policy.</div>

        <button type="submit" class="btn-submit" id="btnSubmitTicket">Submit Refund Request</button>
        <div class="field-error" id="err-submit" style="margin-top:10px;text-align:center;">Something went wrong — please try again.</div>

      </form>
    </div>

    <!-- ── Confirmation ── -->
    <div id="confirmation">
      <div class="check-circle">✅</div>
      <h2>Request Received</h2>
      <p>Thank you — we're sorry for your loss and we'll make this right.</p>
      <div class="ref-number" id="refNumber"></div>
      <p>We'll review your claim and respond to <strong id="confEmail"></strong> within <strong>1–2 business days</strong>.<br />Please keep the fish and bag refrigerated (do not freeze) until we confirm your case.</p>
      <button class="btn-new" onclick="resetForm()">Submit another claim</button>
    </div>

  </div>
</main>

<footer>
  Need help? Email us at <a href="mailto:support@bettabud.com">support@bettabud.com</a>
</footer>

<script>

  // ── Stage 1: Send Code ──
  document.getElementById('btnSendCode').addEventListener('click', function () {
        const email = document.getElementById('emailInput').value.trim();
        const errEl = document.getElementById('err-emailInput');
        const inputEl = document.getElementById('emailInput');
    
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
          inputEl.classList.add('invalid');
          errEl.classList.add('visible');
          return;
        }
        inputEl.classList.remove('invalid');
        errEl.classList.remove('visible');
    
        verifiedEmail = email;
    
        const formData = new FormData();
        formData.append('email', verifiedEmail);
        
        fetch(`otp_email.api.php`, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
            
                showStage('otp');
                
                setTimeout(() => {
                    document.querySelector('.otp-digit').focus();
                }, 80);
            } else {
                errEl.textContent = 'Unable to send verification code.';
                errEl.classList.add('visible');
            }
        })
        .catch(error => {
            console.error(error);
            errEl.textContent = 'Unable to send verification code.';
            errEl.classList.add('visible');
        });
  });

  document.getElementById('emailInput').addEventListener('keydown', function (e) {
    if (e.key === 'Enter') document.getElementById('btnSendCode').click();
  });

  // ── OTP digit inputs ──
  const otpDigits = Array.from(document.querySelectorAll('.otp-digit'));

  otpDigits.forEach(function (input, i) {
    input.addEventListener('input', function () {
      this.value = this.value.replace(/[^0-9]/g, '').slice(-1);
      if (this.value && i < otpDigits.length - 1) otpDigits[i + 1].focus();
      clearOtpError();
    });

    input.addEventListener('keydown', function (e) {
      if (e.key === 'Backspace' && !this.value && i > 0) otpDigits[i - 1].focus();
      if (e.key === 'ArrowLeft'  && i > 0)                otpDigits[i - 1].focus();
      if (e.key === 'ArrowRight' && i < otpDigits.length - 1) otpDigits[i + 1].focus();
      if (e.key === 'Enter') document.getElementById('btnVerify').click();
    });

    if (i === 0) {
      input.addEventListener('paste', function (e) {
        const text = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
        if (text.length >= 6) {
          otpDigits.forEach(function (d, idx) { d.value = text[idx] || ''; });
          otpDigits[Math.min(5, text.length - 1)].focus();
          e.preventDefault();
        }
      });
    }
  });

  function clearOtpError() {
    document.getElementById('err-otp').classList.remove('visible');
    otpDigits.forEach(function (d) { d.classList.remove('invalid'); });
  }

  // ── Stage 2: Verify ──
  document.getElementById('btnVerify').addEventListener('click', function () {
    const entered = otpDigits.map(function (d) { return d.value; }).join('');
    if (entered.length < 6) {
      document.getElementById('err-otp').textContent = 'Please enter all 6 digits.';
      document.getElementById('err-otp').classList.add('visible');
      otpDigits.forEach(function (d) { if (!d.value) d.classList.add('invalid'); });
      return;
    }
    
    const formData = new FormData();
    formData.append('otp', entered);
    
    fetch('otp_verify.api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
    
    if (data.success) {
        document.getElementById('firstName').value =
            data.customer.firstname;
        
        document.getElementById('lastName').value =
            data.customer.lastname;
        
        const orderSelect = document.getElementById('orderNumber');
        
        orderSelect.innerHTML =
            '<option value="">— Select your order —</option>';
        
        data.orders.forEach(order => {
        
            const option = document.createElement('option');
        
            option.value = order.order_id;
        
            option.textContent =
                `${order.order_id} — ${order.order_date}`;
        
            orderSelect.appendChild(option);
        
        });
        
        document.getElementById('verifiedEmailDisplay').textContent =
            verifiedEmail;
        
        showStage('form');
    
    } else {
    
      document.getElementById('err-otp').textContent = 'Incorrect code — please try again.';
      document.getElementById('err-otp').classList.add('visible');
      otpDigits.forEach(function (d) { d.classList.add('invalid'); });
      otpDigits[0].focus();
    }
  });
});

  document.getElementById('btnResend').addEventListener('click', function (e) {
    
  });

  document.getElementById('btnChangeEmail').addEventListener('click', function (e) {
    e.preventDefault();
    otpDigits.forEach(function (d) { d.value = ''; d.classList.remove('invalid'); });
    document.getElementById('err-otp').classList.remove('visible');
    showStage('email');
    document.getElementById('emailInput').focus();
  });

  // ── Stage management ──
  function showStage(stage) {
    document.getElementById('stage-email').style.display = 'none';
    document.getElementById('stage-otp').style.display   = 'none';
    document.getElementById('stage-form').style.display  = 'none';
    document.getElementById('stage-' + stage).style.display = 'block';

    const num = { email: 1, otp: 2, form: 3 }[stage];
    for (var i = 1; i <= 3; i++) {
      var item = document.getElementById('stepItem' + i);
      item.classList.remove('active', 'done');
      if (i < num)      item.classList.add('done');
      else if (i === num) item.classList.add('active');
    }
    document.getElementById('stepLine1').classList.toggle('done', num > 1);
    document.getElementById('stepLine2').classList.toggle('done', num > 2);
  }

  // ── Order → SKU population ──
  // NOTE: per-order SKU/item data isn't available from the backend yet
  // (no confirmed order-items table — see support.class.php notes), so
  // this renders a single "I don't know" option, matching the error
  // copy that already referenced it ("...or 'I don't know'."). Without
  // this, skuBox stayed empty forever and the required-SKU validation
  // could never pass for any order. Swap this for real per-SKU
  // checkboxes once order-item data is available.
  document.getElementById('orderNumber').addEventListener('change', function () {
    var skuBox = document.getElementById('skuBox');

    if (!this.value) {
      skuBox.innerHTML = '<div class="sku-placeholder">Select an order above to see items</div>';
      return;
    }

    skuBox.innerHTML =
      '<label style="display:flex;align-items:center;gap:8px;font-weight:400;">' +
      '<input type="checkbox" name="fishSku" value="unknown"> I don\'t know which item(s)' +
      '</label>';
  });

  // ── Resolution "Other" ──
  document.getElementById('resolution').addEventListener('change', function () {
    var otherField = document.getElementById('resolutionOtherField');
    otherField.style.display = this.value === 'other' ? 'block' : 'none';
    if (this.value !== 'other') {
      document.getElementById('resolutionOther').value = '';
      setError('resolutionOther', false);
    }
    setError('resolution', false);
  });

  document.getElementById('resolutionOther').addEventListener('input', function () {
    setError('resolutionOther', false);
  });

  // ── File upload ──
  var fileDrop   = document.getElementById('fileDrop');
  var photosInput = document.getElementById('photos');
  var fileList   = document.getElementById('fileList');
  var selectedFiles = [];

  ['dragenter', 'dragover'].forEach(function (ev) {
    fileDrop.addEventListener(ev, function (e) { e.preventDefault(); fileDrop.classList.add('dragover'); });
  });
  ['dragleave', 'drop'].forEach(function (ev) {
    fileDrop.addEventListener(ev, function (e) { e.preventDefault(); fileDrop.classList.remove('dragover'); });
  });
  fileDrop.addEventListener('drop', function (e) { addFiles(e.dataTransfer.files); });
  photosInput.addEventListener('change', function () { addFiles(photosInput.files); photosInput.value = ''; });

  function addFiles(files) {
    Array.from(files).forEach(function (f) {
      if (!selectedFiles.find(function (x) { return x.name === f.name && x.size === f.size; })) selectedFiles.push(f);
    });
    renderFileList();
  }

  function removeFile(idx) {
    selectedFiles.splice(idx, 1);
    renderFileList();
  }

  function renderFileList() {
    fileList.innerHTML = selectedFiles.map(function (f, i) {
      return '<span>📄 ' + escHtml(f.name) + ' <button type="button" onclick="removeFile(' + i + ')" title="Remove">✕</button></span>';
    }).join('');
  }

  function escHtml(s) {
    return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  // ── Validation ──
  var requiredFields = ['firstName', 'lastName', 'orderNumber', 'deliveryDate', 'doaCount', 'resolution', 'description'];

  function setError(id, show) {
    var el  = document.getElementById(id);
    var err = document.getElementById('err-' + id);
    if (!el || !err) return;
    el.classList.toggle('invalid', show);
    err.classList.toggle('visible', show);
  }

  function validate() {
    var ok = true;

    requiredFields.forEach(function (id) {
      var el    = document.getElementById(id);
      var empty = !el.value.trim();
      if (id === 'doaCount') {
        var bad = empty || parseInt(el.value) < 1;
        setError(id, bad);
        if (bad) ok = false;
      } else {
        setError(id, empty);
        if (empty) ok = false;
      }
    });

    // Fish SKU — only validate if an order was selected
    var orderVal = document.getElementById('orderNumber').value;
    if (orderVal) {
      var skuBox    = document.getElementById('skuBox');
      var checked   = skuBox.querySelectorAll('input[name="fishSku"]:checked');
      var skuErr    = document.getElementById('err-fishSku');
      if (checked.length === 0) {
        skuBox.classList.add('invalid');
        skuErr.classList.add('visible');
        ok = false;
      }
    }

    // Resolution "other" specify
    if (document.getElementById('resolution').value === 'other') {
      var otherVal = document.getElementById('resolutionOther').value.trim();
      if (!otherVal) { setError('resolutionOther', true); ok = false; }
    }

    // Policy checkbox
    var ack = document.getElementById('policyAck');
    document.getElementById('err-policyAck').classList.toggle('visible', !ack.checked);
    if (!ack.checked) ok = false;

    return ok;
  }

  requiredFields.forEach(function (id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.addEventListener(el.type === 'checkbox' ? 'change' : 'input', function () { setError(id, false); });
  });

  // ── Submission ──
  document.getElementById('doaForm').addEventListener('submit', function (e) {
    e.preventDefault();
    if (!validate()) return;

    var submitBtn = document.getElementById('btnSubmitTicket');
    var submitErr = document.getElementById('err-submit');
    submitErr.classList.remove('visible');
    submitBtn.disabled = true;
    var originalLabel = submitBtn.textContent;
    submitBtn.textContent = 'Submitting…';

    var formData = new FormData(document.getElementById('doaForm'));

    fetch('submit_ticket.api.php', {
      method: 'POST',
      body: formData
    })
    .then(function (response) { return response.json(); })
    .then(function (data) {
      submitBtn.disabled = false;
      submitBtn.textContent = originalLabel;

      if (!data.success) {
        submitErr.textContent = data.message || 'Something went wrong — please try again.';
        submitErr.classList.add('visible');
        return;
      }

      document.getElementById('refNumber').textContent = data.ticket_ref;
      document.getElementById('confEmail').textContent = verifiedEmail;

      document.getElementById('stage-form').style.display = 'none';
      document.getElementById('confirmation').style.display = 'block';

      for (var i = 1; i <= 3; i++) {
        var item = document.getElementById('stepItem' + i);
        item.classList.remove('active');
        item.classList.add('done');
      }
      document.getElementById('stepLine1').classList.add('done');
      document.getElementById('stepLine2').classList.add('done');

      window.scrollTo({ top: 0, behavior: 'smooth' });
    })
    .catch(function (error) {
      console.error(error);
      submitBtn.disabled = false;
      submitBtn.textContent = originalLabel;
      submitErr.textContent = 'Network error — please check your connection and try again.';
      submitErr.classList.add('visible');
    });
  });

  function resetForm() {
    document.getElementById('doaForm').reset();
    document.getElementById('confirmation').style.display = 'none';

    // Reset email stage
    document.getElementById('emailInput').value = '';
    document.getElementById('emailInput').classList.remove('invalid');
    document.getElementById('err-emailInput').classList.remove('visible');

    // Reset OTP stage
    otpDigits.forEach(function (d) { d.value = ''; d.classList.remove('invalid'); });
    document.getElementById('err-otp').classList.remove('visible');

    // Reset form stage
    document.getElementById('skuBox').innerHTML = '<div class="sku-placeholder">Select an order above to see items</div>';
    document.getElementById('resolutionOtherField').style.display = 'none';
    selectedFiles = [];
    renderFileList();
    requiredFields.forEach(function (id) { setError(id, false); });
    document.getElementById('err-policyAck').classList.remove('visible');
    document.getElementById('err-fishSku').classList.remove('visible');
    document.getElementById('skuBox').classList.remove('invalid');
    document.getElementById('err-submit').classList.remove('visible');

    verifiedEmail = '';
    currentOTP    = '';
    showStage('email');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
</script>

</body>
</html>
