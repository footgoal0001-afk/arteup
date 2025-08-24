document.addEventListener("DOMContentLoaded", function () {

  function showLoader() {
    const loader = document.createElement("div");
    loader.className = "msf-loader-overlay";

    loader.innerHTML = `
    <svg class="msf-loader-spinner" viewBox="0 0 50 50">
      <circle cx="25" cy="25" r="20"></circle>
    </svg>
  `;

    document.body.appendChild(loader);
  }



  const form = document.querySelector(".listing-manager-form");
  if (!form) return;

  const allSections = Array.from(form.querySelectorAll(".add-listing-section"));

const submitPageDiv = document.querySelector(".submit-page");

if (!submitPageDiv || !submitPageDiv.classList.contains("multi-step-form")) {
  return; // or throw new Error('Required class not found');
}

  
  const submitButton = form.querySelector('button[name="submit_listing"]');

  if (!submitButton || allSections.length <= 1) {
    return;
  }

  // --- Start of Your Custom Configuration ---
  let stepConfiguration = [];

  try {
    const rawStepsEncoded = document.getElementById(
      "listeo_form_steps_json"
    )?.value;

    if (rawStepsEncoded) {
      const textarea = document.createElement("textarea");
      textarea.innerHTML = rawStepsEncoded;
      const rawSteps = textarea.value;

      stepConfiguration = JSON.parse(rawSteps);
    }
  } catch (e) {
    console.error("Failed to parse step configuration", e);
  }

  // if stepConfiguration is empty or not an array, disable multi-step
  if (!Array.isArray(stepConfiguration) || stepConfiguration.length === 0) {
    return;
  }

  allSections.forEach((section) => {
    section.removeAttribute("style");
  });
  // const stepConfiguration = [
  //   {
  //     title: "Listing Essentials",
  //     selectors: [".basic_info", ".location", ".gallery", ".details"],
  //   },
  //   {
  //     title: "Offerings & Schedule",
  //     selectors: [
  //       ".opening_hours",
  //       ".menu",
  //       ".booking",
  //       ".slots",
  //       ".basic_prices",
  //       ".availability_calendar",
  //     ],
  //   },
  //   {
  //     title: "Final Details",
  //     selectors: [".faq", ".my_listings_section"],
  //   },
  // ];
  // --- End of Your Custom Configuration ---

  let currentStep = 0;
  let highestStepReached = 0;
  const steps = [];

  // Reworked Step Creation Logic
  stepConfiguration.forEach((groupInfo) => {
    const groupSections = [];
    groupInfo.selectors.forEach((selector) => {
      const foundSections = form.querySelectorAll(selector);
      foundSections.forEach((section) => {
        // Ensure we only add sections that actually exist in the form
        if (allSections.includes(section)) {
          groupSections.push(section);
        }
      });
    });
    if (groupSections.length > 0) {
      steps.push(groupSections);
    }
  });

  const progressContainer = document.createElement("div");
  progressContainer.className = "form-progress-container";
  const navContainer = document.createElement("div");
  navContainer.className = "form-navigation";
  const prevButton = document.createElement("button");
  prevButton.type = "button";
  prevButton.className = "btn-prev button";
  prevButton.textContent = "Prev";
  const nextButton = document.createElement("button");
  nextButton.type = "button";
  nextButton.className = "btn-next button";
  nextButton.textContent = "Next";
  form.insertBefore(progressContainer, form.firstChild);
  const lastSection = allSections[allSections.length - 1];
  lastSection.parentNode.insertBefore(navContainer, lastSection.nextSibling);
  navContainer.appendChild(prevButton);
  navContainer.appendChild(nextButton);
  navContainer.appendChild(submitButton);
  if (submitButton.parentElement.nodeName === "P") {
    submitButton.parentElement.style.display = "block";
    submitButton.parentElement.style.margin = "0";
    submitButton.parentElement.classList.add("form-navigation-submit");
  }

  // Reworked Progress Bar Creation
  steps.forEach((stepSections, index) => {
    const stepElement = document.createElement("div");
    stepElement.className = "form-progress-step";
    const icon = document.createElement("div");
    icon.className = "progress-step-icon";
    const titleElement = document.createElement("div");
    titleElement.className = "progress-step-title";

    // Use the title from the new configuration
    titleElement.textContent =
      stepConfiguration[index].title || `Step ${index + 1}`;

    stepElement.appendChild(icon);
    stepElement.appendChild(titleElement);
    progressContainer.appendChild(stepElement);
  });
  const progressSteps = progressContainer.querySelectorAll(
    ".form-progress-step"
  );

  function smoothScrollToTop() {
    window.scrollTo({ top: 0, behavior: "smooth" });
  }

  function isFieldRequired(label) {
    if (!label) return false;
    const iTags = label.querySelectorAll("i");
    for (const iTag of iTags) {
      if (iTag.textContent.trim() === "*") return true;
    }
    return false;
  }

  function validateStep(stepIndex) {
    let isStepValid = true;
    const sectionsToValidate = steps[stepIndex];
    for (const section of sectionsToValidate) {
      const standardFields = section.querySelectorAll(
        'input[required]:not([type="hidden"]), select[required], textarea[required]'
      );
      for (const field of standardFields) {
        if (!field.checkValidity()) {
          isStepValid = false;
          field.classList.add("msf-input-error");
        } else {
          field.classList.remove("msf-input-error");
        }
      }
      const drilldownMenus = section.querySelectorAll("div.drilldown-menu");
      for (const menu of drilldownMenus) {
        const name = menu.getAttribute("data-name");
        if (!name) continue;
        const label = section.querySelector(
          `label[for="${name}"], .label-${name}`
        );
        if (!isFieldRequired(label)) continue;
        const hasValue =
          menu.querySelector("input.drilldown-generated") !== null;
        const menuToggle = menu.querySelector(".menu-toggle");
        if (menuToggle) {
          if (!hasValue) {
            isStepValid = false;
            menuToggle.classList.add("msf-input-error");
          } else {
            menuToggle.classList.remove("msf-input-error");
          }
        }
      }
      const galleryUploader = section.querySelector("#media-uploader");
      if (
        galleryUploader &&
        galleryUploader.getAttribute("data-required") === "required"
      ) {
        const hasImages =
          galleryUploader.querySelector(".dz-image-preview") !== null;
        const existingError = galleryUploader.nextElementSibling;
        if (!hasImages) {
          isStepValid = false;
          if (
            !existingError ||
            !existingError.classList.contains("msf-gallery-error-message")
          ) {
            const errorDiv = document.querySelector(
              ".msf-gallery-error-message"
            );
            if (errorDiv) {
              errorDiv.style.display = "block";
            }
          }
        } else {
          if (
            existingError &&
            existingError.classList.contains("msf-gallery-error-message")
          ) {
            existingError.remove();
          }
        }
      }
      if (typeof tinymce !== "undefined") {
        const textareas = section.querySelectorAll("textarea");
        for (const textarea of textareas) {
          const editorId = textarea.id;
          if (!editorId) continue;
          const editor = tinymce.get(editorId);
          if (!editor) continue;
          const label = section.querySelector(`label[for="${editorId}"]`);
          if (!isFieldRequired(label)) continue;
          const content = editor.getContent({ format: "text" }).trim();
          const editorContainer = editor.getContainer();
          if (content === "") {
            isStepValid = false;
            if (editorContainer)
              editorContainer.classList.add("msf-input-error");
          } else {
            if (editorContainer)
              editorContainer.classList.remove("msf-input-error");
          }
        }
      }
      const fileInputs = section.querySelectorAll('input[type="file"]');
      for (const fileInput of fileInputs) {
        const inputId = fileInput.id;
        if (!inputId) continue;
        const label = section.querySelector(`label[for="${inputId}"]`);
        if (!isFieldRequired(label)) continue;
        const fieldContainer = fileInput.closest(
          ".form-field-container-type-file"
        );
        const uploadWrapper = fileInput.closest(".uploadButton");
        if (uploadWrapper && fieldContainer) {
          const uploadButtonLabel = uploadWrapper.querySelector(
            ".uploadButton-button"
          );
          const hasExistingPreview =
            fieldContainer.querySelector(".listeo-uploaded-file-preview") !==
            null;
          const hasNewFile = fileInput.files.length > 0;
          const isFieldValid = hasNewFile || hasExistingPreview;
          if (uploadButtonLabel) {
            if (!isFieldValid) {
              isStepValid = false;
              uploadButtonLabel.classList.add("msf-input-error");
            } else {
              uploadButtonLabel.classList.remove("msf-input-error");
            }
          }
        }
      }
    }
    return isStepValid;
  }

  function updateStepStatus(stepIndex) {
    const isStepValid = validateStep(stepIndex);
    const stepElement = progressSteps[stepIndex];
    if (isStepValid) {
      stepElement.classList.remove("step-warning");
    } else {
      stepElement.classList.add("step-warning");
    }
  }

  function updateBookingDependencies() {
    const bookingInput = form.querySelector(
      '.booking input[name*="booking_status"], .booking select[name*="booking_status"]'
    );
    if (!bookingInput) return;

    let isEnabled = false;

    if (bookingInput.type === "checkbox" || bookingInput.type === "radio") {
      isEnabled = bookingInput.checked || bookingInput.value === "enabled";
    } else if (bookingInput.tagName === "SELECT") {
      isEnabled = bookingInput.value === "enabled";
    }

    const dependentSelectors = [
      ".basic_prices",
      ".slots",
      ".availability_calendar",
    ];
    dependentSelectors.forEach((selector) => {
      const section = form.querySelector(selector);
      if (!section) return;

      if (isEnabled) {
        section.classList.add("manual-visible");
        section.classList.add("active");
        section.style.display = "";
      } else {
        section.classList.remove("manual-visible");
        section.classList.remove("active");
        section.style.display = "none";
      }
    });
  }

  // Set up initial state and watch for changes
  updateBookingDependencies();
  const bookingInput = form.querySelector(
    '.booking input[name*="booking_status"]'
  );
  if (bookingInput) {
    bookingInput.addEventListener("change", updateBookingDependencies);
  }

  function updateFormUI() {
    allSections.forEach((section) => {
      if (!section.classList.contains("manual-visible")) {
        section.classList.remove("active");
        section.style.display = "none";
      }
    });
    if (steps[currentStep]) {
      const activeSections = steps[currentStep];
      let needsResize = false;

      const isBookingEnabled = form
        .querySelector(".booking")
        ?.classList.contains("switcher-on");

      activeSections.forEach((section) => {
        const sectionClass = [...section.classList].find((cls) =>
          [".basic_prices", ".slots", ".availability_calendar"].includes(
            "." + cls
          )
        );

        const isDependentSection = !!sectionClass;

        if (isDependentSection && !isBookingEnabled) {
          section.classList.remove("active");
          section.style.display = "none";
          return;
        }

        section.classList.add("active");
        section.style.display = "";

        if (
          section.querySelector("#submit_map") ||
          section.querySelector(".fullCalendar, .fc")
        ) {
          needsResize = true;
        }
      });

      if (needsResize) {
        setTimeout(() => {
          window.dispatchEvent(new Event("resize"));
        }, 50);
      }
    }

    progressSteps.forEach((step, index) => {
      const icon = step.querySelector(".progress-step-icon");
      step.classList.remove("active", "completed");
      if (
        index <= highestStepReached &&
        !step.classList.contains("step-warning")
      ) {
        step.classList.add("completed");
      }
      if (index === currentStep) {
        step.classList.add("active");
        step.classList.remove("completed");
      }
      if (
        step.classList.contains("completed") &&
        !step.classList.contains("active")
      ) {
        icon.textContent = "";
      } else {
        icon.textContent = index + 1;
      }
    });
    prevButton.style.display = currentStep === 0 ? "none" : "inline-block";
    nextButton.style.display =
      currentStep === steps.length - 1 ? "none" : "inline-block";
    submitButton.style.display =
      currentStep === steps.length - 1 ? "inline-block" : "none";
  }

  progressSteps.forEach((step, index) => {
    step.addEventListener("click", () => {
      if (index === currentStep) return;
      if (index > currentStep) {
        for (let i = currentStep; i < index; i++) {
          updateStepStatus(i);
        }
      } else {
        updateStepStatus(currentStep);
      }
      currentStep = index;
      highestStepReached = Math.max(highestStepReached, currentStep);
      updateFormUI();
      smoothScrollToTop();
    });
  });

  nextButton.addEventListener("click", () => {
    updateStepStatus(currentStep);
    if (currentStep < steps.length - 1) {
      currentStep++;
      highestStepReached = Math.max(highestStepReached, currentStep);
      updateFormUI();
      smoothScrollToTop();
    }
  });

  prevButton.addEventListener("click", () => {
    updateStepStatus(currentStep);
    if (currentStep > 0) {
      currentStep--;
      updateFormUI();
      smoothScrollToTop();
    }
  });

  submitButton.addEventListener("click", (e) => {
    const isPreview =
      e.target.name === "preview_listing" ||
      e.target.value.toLowerCase().includes("preview") ||
      e.target.textContent.toLowerCase().includes("preview");

    // Always validate steps
    for (let i = 0; i < steps.length; i++) {
      updateStepStatus(i);
    }

    let firstInvalidStep = -1;
    progressSteps.forEach((step, index) => {
      if (step.classList.contains("step-warning") && firstInvalidStep === -1) {
        firstInvalidStep = index;
      }
    });

    if (firstInvalidStep !== -1) {
      e.preventDefault(); // prevent even preview from submitting
      currentStep = firstInvalidStep;
      highestStepReached = Math.max(highestStepReached, currentStep);
      updateFormUI();
      smoothScrollToTop();

      const firstInvalidField = steps[firstInvalidStep][0].querySelector(
        ".msf-input-error, .msf-gallery-error-message"
      );
      if (firstInvalidField) firstInvalidField.focus({ preventScroll: true });
      // alert(
      //   "Please correct the errors on the highlighted step before continuing."
      // );
      return;
    }

    // If valid
    if (isPreview) {
       showLoader();
       allSections.forEach((section) => {
         section.classList.add("active", "msf-preview-hidden");
       });

       progressContainer.style.display = "none";
       navContainer.style.display = "none";
        
      console.log("Preview button clicked - showing all sections");
      return;
    }

    e.preventDefault();
    console.log("Form is valid. Submitting...");
    form.submit();
  });


  const previewButton = form.querySelector(
    'button[name="preview_listing"], input[name="preview_listing"]'
  );
  if (previewButton) {
    previewButton.addEventListener("click", (e) => {
      // Don't prevent default - let preview work normally

      // Temporarily show all sections for preview
      allSections.forEach((section) => {
        section.classList.add("active");
        section.style.display = "block";
      });

      // Let the preview submission proceed without validation
      console.log("Preview button clicked - showing all sections");
    });
  }

  // Alternative: If preview button is identified differently, try this selector
  const previewButtons = form.querySelectorAll(
    'button[value*="preview"], input[value*="preview"], [name*="preview"]'
  );
  previewButtons.forEach((button) => {
    button.addEventListener("click", (e) => {
      allSections.forEach((section) => {
        section.classList.add("active");
        section.style.display = "block";
      });
      console.log("Preview button clicked - showing all sections");
    });
  });

  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get("action") === "edit") {
    console.log("Edit mode detected. All steps will be marked as completed.");
    highestStepReached = steps.length - 1;
  }
  updateBookingDependencies();
  updateFormUI();
});
