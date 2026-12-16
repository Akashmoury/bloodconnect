// Mobile navigation toggle
document.addEventListener("DOMContentLoaded", () => {
  const navToggle = document.querySelector(".nav-toggle");
  const navLinks = document.querySelector(".nav-links");

  if (navToggle && navLinks) {
    navToggle.addEventListener("click", () => {
      navLinks.classList.toggle("open");
    });

    // Close menu on link click (mobile)
    navLinks.addEventListener("click", (e) => {
      if (e.target.tagName === "A" && navLinks.classList.contains("open")) {
        navLinks.classList.remove("open");
      }
    });
  }

  // Donor form validation
  const donorForm = document.getElementById("donorForm");
  if (donorForm) {
    donorForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const nameInput = document.getElementById("donorName");
      const emailInput = document.getElementById("donorEmail");
      const phoneInput = document.getElementById("donorPhone");
      const bloodInput = document.getElementById("donorBlood");
      const cityInput = document.getElementById("donorCity");
      const daysInput = document.getElementById("lastDonationDays");
      const messageBox = document.getElementById("donorFormMessage");

      const inputs = [
        nameInput,
        emailInput,
        phoneInput,
        bloodInput,
        cityInput,
        daysInput,
      ];
      inputs.forEach((input) => input.classList.remove("error"));
      messageBox.textContent = "";
      messageBox.className = "form-message";

      let hasError = false;

      if (!nameInput.value.trim()) {
        nameInput.classList.add("error");
        hasError = true;
      }

      if (!validateEmail(emailInput.value)) {
        emailInput.classList.add("error");
        hasError = true;
      }

      if (!/^[0-9+\s-]{8,15}$/.test(phoneInput.value.trim())) {
        phoneInput.classList.add("error");
        hasError = true;
      }

      if (!bloodInput.value) {
        bloodInput.classList.add("error");
        hasError = true;
      }

      if (!cityInput.value.trim()) {
        cityInput.classList.add("error");
        hasError = true;
      }

      const days = parseInt(daysInput.value, 10);
      if (isNaN(days) || days < 0) {
        daysInput.classList.add("error");
        hasError = true;
      }

      if (hasError) {
        messageBox.textContent =
          "Please correct the highlighted fields before submitting.";
        messageBox.classList.add("error");
        return;
      }

      let eligibilityNote = "";
      if (days < 90) {
        eligibilityNote =
          "Note: According to the 90-day rule, you may not yet be eligible to donate again.";
      } else {
        eligibilityNote = "You appear to be eligible under the 90-day rule.";
      }

      messageBox.textContent =
        "Registration submitted successfully! " + eligibilityNote;
      messageBox.classList.add("success");
      donorForm.reset();
    });
  }

  // Dummy donor search
  const searchForm = document.getElementById("searchForm");
  if (searchForm) {
    const resultsContainer = document.getElementById("resultsContainer");

    const dummyDonors = [
      {
        name: "Aarav Sharma",
        blood: "A+",
        city: "Mumbai",
        lastDonationDays: 120,
        phone: "+91 98765 00123",
      },
      {
        name: "Priya Patel",
        blood: "O+",
        city: "Ahmedabad",
        lastDonationDays: 60,
        phone: "+91 98765 00456",
      },
      {
        name: "Rahul Verma",
        blood: "B+",
        city: "Delhi",
        lastDonationDays: 95,
        phone: "+91 98765 00789",
      },
      {
        name: "Sneha Nair",
        blood: "AB-",
        city: "Mumbai",
        lastDonationDays: 200,
        phone: "+91 98765 00234",
      },
      {
        name: "Vikram Singh",
        blood: "O-",
        city: "Pune",
        lastDonationDays: 40,
        phone: "+91 98765 00321",
      },
    ];

    const renderResults = (results) => {
      if (!resultsContainer) return;
      resultsContainer.innerHTML = "";
      if (!results.length) {
        resultsContainer.innerHTML =
          '<p class="hint">No donors found for the selected criteria in the sample data.</p>';
        return;
      }

      results.forEach((donor) => {
        const card = document.createElement("article");
        card.className = "card result-card";

        const eligible = donor.lastDonationDays >= 90;

        card.innerHTML = `
          <div class="result-header">
            <span class="result-name">${donor.name}</span>
            <span class="result-blood">${donor.blood}</span>
          </div>
          <div class="result-meta">
            <div><i class="fa-solid fa-location-dot"></i> ${donor.city}</div>
            <div><i class="fa-solid fa-phone"></i> ${donor.phone}</div>
            <div>Last donated: ${donor.lastDonationDays} days ago</div>
            <span class="badge-eligible ${
              eligible ? "" : "badge-not-eligible"
            }">
              ${eligible ? "Eligible under 90-day rule" : "Not yet eligible"}
            </span>
          </div>
        `;

        resultsContainer.appendChild(card);
      });
    };

    // Initial render with all donors as an example
    renderResults(dummyDonors);

    searchForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const blood = document.getElementById("searchBlood").value;
      const city = document
        .getElementById("searchCity")
        .value.trim()
        .toLowerCase();

      const results = dummyDonors.filter((donor) => {
        const cityMatch = donor.city.toLowerCase().includes(city);
        const bloodMatch = blood ? donor.blood === blood : true;
        return cityMatch && bloodMatch;
      });

      renderResults(results);
    });
  }

  // Contact form simple validation
  const contactForm = document.getElementById("contactForm");
  if (contactForm) {
    contactForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const nameInput = document.getElementById("contactName");
      const emailInput = document.getElementById("contactEmail");
      const messageInput = document.getElementById("contactMessage");
      const messageBox = document.getElementById("contactFormMessage");

      const inputs = [nameInput, emailInput, messageInput];
      inputs.forEach((input) => input.classList.remove("error"));
      messageBox.textContent = "";
      messageBox.className = "form-message";

      let hasError = false;
      if (!nameInput.value.trim()) {
        nameInput.classList.add("error");
        hasError = true;
      }
      if (!validateEmail(emailInput.value)) {
        emailInput.classList.add("error");
        hasError = true;
      }
      if (!messageInput.value.trim()) {
        messageInput.classList.add("error");
        hasError = true;
      }

      if (hasError) {
        messageBox.textContent =
          "Please fill in all fields with valid information.";
        messageBox.classList.add("error");
        return;
      }

      messageBox.textContent =
        "Thank you for contacting us! We will respond shortly.";
      messageBox.classList.add("success");
      contactForm.reset();
    });
  }
});

function validateEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

