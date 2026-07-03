(function () {
  if (!window.geFormBridge) return;

  var cfg = window.geFormBridge;

  function isEmail(value) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
  }

  function validateHome(values) {
    var errors = {};
    if (!values.name) errors.name = "Name is required";
    if (!values.email || !isEmail(values.email)) errors.email = "Invalid email";
    if (!values.phone || values.phone.length < 7) errors.phone = "Invalid phone";
    if (!values.message) errors.message = "Message is required";
    return errors;
  }

  function validateContact(values, requireInquiry) {
    var errors = {};
    if (!values.name) errors.name = "Name is required";
    if (!values.email || !isEmail(values.email)) errors.email = "Invalid email";
    if (!values.phone || values.phone.length < 7) errors.phone = "Invalid phone";
    if (requireInquiry && !values.inquiry) errors.inquiry = "Please choose an option";
    if (!values.message) errors.message = "Message is required";
    return errors;
  }

  function showErrors(form, errors, attr) {
    form.querySelectorAll("[" + attr + "]").forEach(function (el) {
      var key = el.getAttribute(attr);
      var field = el.closest(".ge-contact__field, .ge-cp-form__field");
      if (errors[key]) {
        el.textContent = errors[key];
        el.hidden = false;
        if (field) field.classList.add("is-error");
      } else {
        el.textContent = "";
        el.hidden = true;
        if (field) field.classList.remove("is-error");
      }
    });
  }

  function buildFluentPayload(values) {
    var map = cfg.fieldMap || {};
    var data = new URLSearchParams();
    var pairs = {
      name: map.name,
      email: map.email,
      phone: map.phone,
      message: map.message,
      inquiry: map.inquiry,
    };

    Object.keys(pairs).forEach(function (key) {
      var ffName = pairs[key];
      if (!ffName || values[key] === undefined || values[key] === "") return;
      data.append(ffName, values[key]);
    });

    data.append(cfg.nonceKey, cfg.nonce);
    data.append("__fluent_form_embded_post_id", String(cfg.postId || 0));
    data.append("_wp_http_referer", window.location.href);
    return data;
  }

  function submitToFluent(values) {
    var body = new URLSearchParams();
    body.append("action", "fluentform_submit");
    body.append("form_id", String(cfg.formId));
    body.append("data", buildFluentPayload(values).toString());

    return fetch(cfg.ajaxUrl, {
      method: "POST",
      credentials: "same-origin",
      headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
      body: body.toString(),
    }).then(function (res) {
      return res.json();
    });
  }

  function bindHomeForm() {
    var form = document.querySelector('[data-ge-form="home"]');
    var success = document.querySelector("[data-contact-success]");
    var resetBtn = document.querySelector("[data-contact-reset]");
    if (!form || !success) return;

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var data = new FormData(form);
      var values = {
        name: String(data.get("name") || "").trim(),
        email: String(data.get("email") || "").trim(),
        phone: String(data.get("phone") || "").trim(),
        message: String(data.get("message") || "").trim(),
      };
      var errors = validateHome(values);
      showErrors(form, errors, "data-error");
      if (Object.keys(errors).length) return;

      var label = form.querySelector("[data-submit-label]");
      var btn = form.querySelector(".ge-contact__submit");
      if (label) label.textContent = "Sending";
      if (btn) btn.disabled = true;

      submitToFluent(values)
        .then(function (json) {
          if (!json || !json.success) {
            throw new Error((json && json.data && json.data.message) || "Submission failed");
          }
          form.querySelectorAll(".ge-contact__fields, .ge-contact__row").forEach(function (el) {
            el.hidden = true;
          });
          form.querySelector(".ge-contact__form-title").hidden = true;
          success.hidden = false;
          form.reset();
        })
        .catch(function () {
          alert("Sorry, something went wrong. Please call or email us directly.");
        })
        .finally(function () {
          if (label) label.textContent = "Get a Quote";
          if (btn) btn.disabled = false;
        });
    });

    if (resetBtn) {
      resetBtn.addEventListener("click", function () {
        success.hidden = true;
        form.querySelector(".ge-contact__form-title").hidden = false;
        form.querySelectorAll(".ge-contact__fields, .ge-contact__row").forEach(function (el) {
          el.hidden = false;
        });
      });
    }
  }

  function bindContactForm() {
    var form = document.querySelector('[data-ge-form="contact"]');
    var success = document.querySelector("[data-contact-page-success]");
    var resetBtn = document.querySelector("[data-contact-page-reset]");
    if (!form || !success) return;

    var requireInquiry = !!form.querySelector('[name="inquiry"]');
    var autoResetTimer = null;

    function toggleSuccess(showSuccess) {
      form.querySelectorAll(".ge-cp-form__fields, .ge-cp-form__field--full, .ge-cp-form__submit").forEach(function (el) {
        el.hidden = showSuccess;
      });
      success.hidden = !showSuccess;
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var data = new FormData(form);
      var values = {
        name: String(data.get("name") || "").trim(),
        email: String(data.get("email") || "").trim(),
        phone: String(data.get("phone") || "").trim(),
        inquiry: String(data.get("inquiry") || "").trim(),
        message: String(data.get("message") || "").trim(),
      };
      var errors = validateContact(values, requireInquiry);
      showErrors(form, errors, "data-cp-error");
      if (Object.keys(errors).length) return;

      var label = form.querySelector("[data-cp-submit-label]");
      var btn = form.querySelector(".ge-cp-form__submit");
      if (label) label.textContent = "Sending";
      if (btn) btn.disabled = true;

      submitToFluent(values)
        .then(function (json) {
          if (!json || !json.success) {
            throw new Error((json && json.data && json.data.message) || "Submission failed");
          }
          toggleSuccess(true);
          form.reset();
          clearTimeout(autoResetTimer);
          autoResetTimer = setTimeout(function () {
            toggleSuccess(false);
          }, 3000);
        })
        .catch(function () {
          alert("Sorry, something went wrong. Please call or email us directly.");
        })
        .finally(function () {
          if (label) label.textContent = "Submit Now";
          if (btn) btn.disabled = false;
        });
    });

    if (resetBtn) {
      resetBtn.addEventListener("click", function () {
        clearTimeout(autoResetTimer);
        toggleSuccess(false);
      });
    }
  }

  bindHomeForm();
  bindContactForm();
})();
