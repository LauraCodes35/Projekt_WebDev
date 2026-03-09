// Helper für wiederkehrende DOM-Operationen
function byId(id) {
  return document.getElementById(id);
}

function onClick(idOrEl, handler) {
  const el = (typeof idOrEl === "string") ? byId(idOrEl) : idOrEl;
  if (el) el.addEventListener("click", handler);
  return el;
}

function toggleHidden(el, force) {
  if (!el) return;
  const show = (force !== undefined) ? force : el.classList.contains("hidden");
  el.classList.toggle("hidden", !show);
}

// Initialisierung der globalen + der richtigen UI-Komponenten je nach Seite
document.addEventListener("DOMContentLoaded", () => {
  initGlobalUI();

    if (document.body.dataset.page === "admin") {
        initAdminUI();
    }
    if (document.body.dataset.page === "cart") {
        initCartUI();
    }
    if (document.body.dataset.page === "produktdetails") {
        initProductDetailsUI();
    }

    if (document.body.dataset.page === "login") {
        initLoginUI();
    }
    if (document.body.dataset.page === "register") {
        initRegisterUI();
    }

    if (document.body.dataset.page === "checkout") {
        initCheckoutUI();
    }

});


function initGlobalUI() {
  const mobileMenu = byId("dropdownMenu");
  onClick("menuToggle", () => toggleHidden(mobileMenu));

  const searchToggle = byId("searchToggle");
  const searchBar = byId("searchBar");

  onClick(searchToggle, () => toggleHidden(searchBar));

  // Klick außerhalb schließt Suchfeld
  if (searchToggle && searchBar) {
    document.addEventListener("click", (e) => {
      if (searchBar.classList.contains("hidden")) return;
      if (!searchToggle.contains(e.target) && !searchBar.contains(e.target)) {
        toggleHidden(searchBar, false);
      }
    });
  }
  initBackToTop();
}

function initLoginUI() {
  const loginView = byId("loginView");
  const forgotView = byId("forgotView");
  const forgotPasswordBtn = byId("forgotPasswordBtn");
  const backToLogin = byId("backToLogin");

  // Wenn die Views nicht existieren, ist es nicht die Login-Seite
  if (!loginView || !forgotView) return;

  if (backToLogin) {
    backToLogin.addEventListener("click", () => {
      toggleHidden(forgotView, false);
      toggleHidden(loginView, true);
    });
  }

  if (forgotPasswordBtn) {
    forgotPasswordBtn.addEventListener("click", () => {
      toggleHidden(loginView, false);
      toggleHidden(forgotView, true);
    });
  }
}

function initRegisterUI() {
  if (document.body.dataset.page !== "register") return;

  const form = byId("registerForm");
  const regError = byId("regError");
  const terms = byId("terms");
  const pw = byId("password");
  const pw2 = byId("passwordConfirm");

  if (!form || !regError || !terms || !pw || !pw2) return;

  const requiredFields = document.querySelectorAll('.required-field:not(#terms)');

  form.addEventListener("submit", (e) => {
    let ok = true;
    regError.classList.add("hidden");
    regError.textContent = "";

    // Pflichtfelder prüfen
    requiredFields.forEach(f => {
      f.classList.remove("border-red-500");

      const isCheckbox = f.type === "checkbox";
      const isOk = isCheckbox ? f.checked : !!f.value.trim();

      if (!isOk) {
        f.classList.add("border-red-500");
        ok = false;
      }
    });

    if (!ok) {
      e.preventDefault();
      regError.textContent = "Bitte alle Pflichtfelder korrekt ausfüllen.";
      regError.classList.remove("hidden");
      return;
    }

    // Passwortlänge
    if (pw.value.trim().length < 8) {
      e.preventDefault();
      pw.classList.add("border-red-500");
      regError.textContent = "Das Passwort muss mindestens 8 Zeichen lang sein.";
      regError.classList.remove("hidden");
      return;
    }

    // Passwort-Übereinstimmung
    pw.classList.remove("border-red-500");
    pw2.classList.remove("border-red-500");

    if (pw.value.trim() !== pw2.value.trim()) {
      e.preventDefault();
      pw.classList.add("border-red-500");
      pw2.classList.add("border-red-500");
      regError.textContent = "Die Passwörter stimmen nicht überein.";
      regError.classList.remove("hidden");
      return;
    }

    // AGB/DSE
    if (!terms.checked) {
      e.preventDefault();
      regError.textContent = "Bitte AGB und Datenschutzerklärung akzeptieren.";
      regError.classList.remove("hidden");
      return;
    }
  });
}

function initCheckoutUI() {
      const IS_LOGGED_IN = document.body.dataset.loggedIn === "1";

            // --- Checkout Steps Steuerung --- //
      function showStep(stepId) {

        // Alle Steps verstecken
        document.querySelectorAll("section[id^='step-']").forEach(s => {
            s.classList.add("hidden");
        });

        // Gewünschten Step anzeigen
        const step = document.getElementById(stepId);
        if (step) {
            step.classList.remove("hidden");
        }

        if (stepId === "step-confirm") {
            if (window.fillConfirmStep) {
                fillConfirmStep();
            }
        }
        }

        // Start
        showStep("step-overview");

        // Buttons
        const backBtn = document.getElementById("btn-overview-back");
        const nextBtn = document.getElementById("btn-overview-next");

        if (backBtn) {
            backBtn.addEventListener("click", () => {
                window.location.href = "warenkorb.php";
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener("click", () => {
                showStep(IS_LOGGED_IN ? "step-address" : "step-auth");
            });

        }


        // Auth Step (bei nicht eingeloggten Kunden)
        const authLogin    = document.getElementById("btn-auth-login");
        const authRegister = document.getElementById("btn-auth-register");
        const authGuest    = document.getElementById("btn-auth-guest");
        const authBack     = document.getElementById("btn-auth-back");

        if (authLogin && authRegister && authGuest && authBack) {

        authLogin.addEventListener("click", () => {
        window.location.href = "login.php?return=checkout.php";
        });

        authRegister.addEventListener("click", () => {
            window.location.href = "register.php?return=checkout.php&step=address";
        });

        authGuest.addEventListener("click", () => {
            showStep("step-address"); 
        });

        authBack.addEventListener("click", () => {
            window.location.href = "warenkorb.php";
        });
        }

        //Adresseingabe-Step
        const addressNext  = document.getElementById("btn-address-next");
        const addressBack  = document.getElementById("btn-address-back");
        const addressErrorUser = document.getElementById("addressErrorUser");
        const addressErrorGuest = document.getElementById("addressErrorGuest");
        
        function getActiveAddressErrorBox() {
            if (document.getElementById("userAddressForm")) return addressErrorUser;
            return addressErrorGuest;
            }
        if (addressNext && addressBack) {

        addressNext.addEventListener("click", (e) => {

            let ok = true;

            // Alle Pflichtfelder im Address-Step prüfen
            document.querySelectorAll("#step-address .required-field").forEach(field => {

                if (!field.value.trim()) {
                    ok = false;
                    field.classList.add("border-red-500");
                } else {
                    field.classList.remove("border-red-500");
                }
            });

            const box = getActiveAddressErrorBox();

            if (!ok) {
                if (box) {
            box.classList.remove("hidden");
            box.scrollIntoView({ behavior: "smooth", block: "center" });
        }
        return;
        }

        // ok -> Fehlermeldung ausblenden
        if (box) box.classList.add("hidden");

        showStep("step-payment");
    });

        addressBack.addEventListener("click", () => {
        showStep(IS_LOGGED_IN ? "step-overview" : "step-auth");
        });
    }
    // PAYMENT STEP
    const payNext  = document.getElementById("btn-payment-next");
    const payBack  = document.getElementById("btn-payment-back");
    const paymentError = document.getElementById("paymentError");

    if (payNext && payBack) {

        // Akkordeon: immer nur ein Panel geöffnet
        document.querySelectorAll(".payment-radio").forEach(radio => {
            radio.addEventListener("change", () => {

                // Alle Panels schließen
                document.querySelectorAll(".payment-panel").forEach(p => p.classList.add("hidden"));

                // Panel öffnen
                const id = radio.id.replace("pay-", "panel-");
                const panel = document.getElementById(id);
                if (panel) panel.classList.remove("hidden");

                // Fehler ausblenden beim erneuten Auswählen
                paymentError.classList.add("hidden");
            });
        });

        // Weiter-Button
        payNext.addEventListener("click", (e) => {

            const selected = document.querySelector("input[name='payment']:checked");
            if (!selected) {
                e.preventDefault();
                paymentError.textContent = "Bitte eine Zahlungsart wählen.";
                paymentError.classList.remove("hidden");
                paymentError.scrollIntoView({ behavior: "smooth", block: "center" });
                return;
            }

            // relevante Pflichtfelder nur im geöffneten Panel
            const activePanel = document.getElementById(
                selected.id.replace("pay-", "panel-")
            );

            let ok = true;

            activePanel.querySelectorAll(".payment-required").forEach(field => {

                if (!field.value.trim()) {
                    ok = false;
                    field.classList.add("border-red-500");
                } else {
                    field.classList.remove("border-red-500");
                }
            });

            if (!ok) {
                e.preventDefault();
                paymentError.textContent = "Bitte alle Pflichtfelder ausfüllen.";
                paymentError.classList.remove("hidden");
                paymentError.scrollIntoView({ behavior: "smooth", block: "center" });
                return;
            }

            // Wenn ok:
            paymentError.classList.add("hidden");

            showStep("step-confirm");
        });

        payBack.addEventListener("click", () => {
            showStep("step-address");
        });
    }
    // STEP CONFIRM
    const confBack    = document.getElementById("btn-confirm-back");
    const confSubmit  = document.getElementById("btn-confirm-submit");

    if (confBack && confSubmit) {

        // Wird von showStep("step-confirm") automatisch ausgeführt:
        window.fillConfirmStep = function () {

            // 1. Herausfinden, ob der Nutzer eingeloggt ist:
            const userForm  = document.getElementById("userAddressForm");
            const guestForm = document.getElementById("guestAddressForm");

            // Hilfsfunktion: Hole Wert aus Feld, falls es existiert
            const getVal = (id) => {
                const el = document.getElementById(id);
                return el ? el.value.trim() : "";
            };

            // 2. Adresse befüllen
            if (userForm && !userForm.classList.contains("hidden")) {
                document.getElementById("conf-name").textContent =
                    getVal("user-firstname") + " " + getVal("user-lastname");

                document.getElementById("conf-street").textContent = getVal("user-street");
                document.getElementById("conf-zip").textContent    = getVal("user-zip");
                document.getElementById("conf-city").textContent   = getVal("user-city");
                document.getElementById("conf-mail").textContent   = getVal("user-email");
                document.getElementById("conf-phone").textContent  = getVal("user-phone");

            } else if (guestForm && !guestForm.classList.contains("hidden")) {
                document.getElementById("conf-name").textContent =
                    getVal("guest-firstname") + " " + getVal("guest-lastname");

                document.getElementById("conf-street").textContent = getVal("guest-street");
                document.getElementById("conf-zip").textContent    = getVal("guest-zip");
                document.getElementById("conf-city").textContent   = getVal("guest-city");
                document.getElementById("conf-mail").textContent   = getVal("guest-email");
                document.getElementById("conf-phone").textContent  = getVal("guest-phone");
            }

            // 3. Zahlungsart auslesen
            const selected = document.querySelector("input[name='payment']:checked");
            const pm = selected ? selected.value : "";

            document.getElementById("conf-payment-method").textContent = pm.toUpperCase();

            // Alle Info-Container ausblenden
            ["conf-paypal","conf-klarna","conf-stripe","conf-card"].forEach(id => {
                document.getElementById(id).classList.add("hidden");
            });

            // Je nach Zahlungsart entsprechende Infos anzeigen
            if (pm === "paypal") {
                const box = document.getElementById("conf-paypal");
                box.innerHTML = `
                    PayPal E-Mail: ${getVal("paypal-mail")}<br>
                    Telefonnummer: ${getVal("paypal-phone")}
                `;
                box.classList.remove("hidden");
            }

            if (pm === "klarna") {
                const box = document.getElementById("conf-klarna");
                box.innerHTML = `
                    E-Mail: ${getVal("klarna-mail")}<br>
                    Telefonnummer: ${getVal("klarna-phone")}
                `;
                box.classList.remove("hidden");
            }

            if (pm === "stripe") {
                const box = document.getElementById("conf-stripe");
                box.innerHTML = `
                    Stripe E-Mail: ${getVal("stripe-mail")}
                `;
                box.classList.remove("hidden");
            }

            if (pm === "card") {
                const box = document.getElementById("conf-card");
                box.innerHTML = `
                    Kartennummer: ${getVal("card-number")}<br>
                    Inhaber: ${getVal("card-holder")}<br>
                    Ablauf: ${getVal("card-exp")}<br>
                    CVC: ${getVal("card-cvc")}
                `;
                box.classList.remove("hidden");
            }

            // 4. Preise befüllen (du hattest IDs bereits im Overview)
            document.getElementById("conf-subtotal").textContent =
                document.getElementById("subtotal").textContent;

            document.getElementById("conf-shipping").textContent =
                document.getElementById("shipping").textContent;

            document.getElementById("conf-total").textContent =
                document.getElementById("total").textContent;
        };

        // Zurück
        confBack.addEventListener("click", () => {
            showStep("step-payment");
        });

        // Bestellung abschließen 
        confSubmit.addEventListener("click", async () => {

        // Button gegen Doppelklick sperren
        confSubmit.disabled = true;
        confSubmit.classList.add("opacity-60", "cursor-not-allowed");

        try {
            // 1) Quelle für Adresse finden (User-Form oder Guest-Form)
            const userForm  = document.getElementById("userAddressForm");
            const guestForm = document.getElementById("guestAddressForm");

            const getVal = (id) => {
                const el = document.getElementById(id);
                return el ? el.value.trim() : "";
            };

            const isUser = !!userForm; // wenn eingeloggt, existiert userForm
            const prefix = isUser ? "user-" : "guest-";

            const firstname = getVal(prefix + "firstname");
            const lastname  = getVal(prefix + "lastname");
            const street    = getVal(prefix + "street");
            const zip       = getVal(prefix + "zip");
            const city      = getVal(prefix + "city");
            const email     = getVal(prefix + "email");
            const phone     = getVal(prefix + "phone");

            // 2) Payment-Methode lesen
            const selected = document.querySelector("input[name='payment']:checked");
            const payment_method = selected ? selected.value : "";

            // Mini-Validierung (damit du nicht leere Requests schickst)
            if (!firstname || !lastname || !street || !zip || !city || !email) {
                alert("Bitte Adresse vollständig ausfüllen.");
                confSubmit.disabled = false;
                confSubmit.classList.remove("opacity-60", "cursor-not-allowed");
                return;
            }
            if (!payment_method) {
                alert("Bitte Zahlungsart wählen.");
                confSubmit.disabled = false;
                confSubmit.classList.remove("opacity-60", "cursor-not-allowed");
                return;
            }

            // 3) POST an place_order.php
            const fd = new FormData();
            fd.append("firstname", firstname);
            fd.append("lastname", lastname);
            fd.append("street", street);
            fd.append("zip", zip);
            fd.append("city", city);
            fd.append("country", "Deutschland"); // optional
            fd.append("email", email);
            fd.append("phone", phone);
            fd.append("payment_method", payment_method);

            const base = window.BASE_URL || "";
            const res = await fetch(`${base}/actions/place_order.php`, { method: "POST", body: fd });

            const txt = await res.text();

            if (!res.ok || !txt || !txt.startsWith("OK:")) {
                const msg = txt ? txt : "Unbekannter Fehler beim Speichern der Bestellung.";
                alert(msg);
                confSubmit.disabled = false;
                confSubmit.classList.remove("opacity-60", "cursor-not-allowed");
                return;
            }
            // Erfolg: Checkout zeigen
            showStep("step-success");
        }
         catch (err) {
            console.error(err);
            alert("Netzwerkfehler. Bitte nochmal versuchen.");
            confSubmit.disabled = false;
            confSubmit.classList.remove("opacity-60", "cursor-not-allowed");
        }
    });
        }
        // SUCCESS STEP
        const successBtn = document.getElementById("btn-success-shop");

        if (successBtn) {
            successBtn.addEventListener("click", () => {
                window.location.href = "index.php";
            });
        }
    }



    function initAdminUI() {
  // 1) Kategorieformular
  const addForm = byId("add-category-form");
  onClick("btn-show-form", () => toggleHidden(addForm, true));
  onClick("btn-cancel-form", () => toggleHidden(addForm, false));

  // 2) Kategorie-Details
  const detailView = byId("category-detail-view");
  onClick("btn-close-detail", () => toggleHidden(detailView, false));

  const detailId = byId("detail-id");
  const detailName = byId("detail-name");
  const detailParent = byId("detail-parent");
  const detailCreated = byId("detail-created");
  const detailNumber = byId("detail-number");

  const hiddenCategoryId = byId("detail-category-id");
  const detailStatus = byId("detail-status");
  const productsLink = byId("detail-products-link");

  document.querySelectorAll(".btn-view").forEach(btn => {
    btn.addEventListener("click", () => {
      if (!detailView) return;

      const id = btn.getAttribute("data-id");
      if (!id) return;

      const name = btn.getAttribute("data-name") || "";
      const parent = btn.getAttribute("data-parent") || "–";
      const status = btn.getAttribute("data-status") || "active";
      const created = btn.getAttribute("data-created") || "";
      const number = btn.getAttribute("data-number") || "";

      if (detailId) detailId.textContent = id;
      if (detailName) detailName.textContent = name;
      if (detailParent) detailParent.textContent = parent;
      if (detailCreated) detailCreated.textContent = created;
      if (detailNumber) detailNumber.textContent = number;

      if (hiddenCategoryId) hiddenCategoryId.value = id;
      if (detailStatus) detailStatus.value = (status === "inactive") ? "inactive" : "active";

      if (productsLink) {
        productsLink.href = "admin_produkte.php?category_id=" + encodeURIComponent(id);
      }

      toggleHidden(detailView, true);
      detailView.scrollIntoView({ behavior: "smooth", block: "start" });
    });
  });

  // 3) Produkt löschen
  document.querySelectorAll(".btn-delete-product").forEach(btn => {
    btn.addEventListener("click", () => {
      const id = btn.getAttribute("data-id");
      if (!id) return;

      if (confirm("Soll dieses Produkt wirklich gelöscht werden?")) {
        window.location.href = "admin_produkt_delete.php?id=" + encodeURIComponent(id);
      }
    });
  });

  // 4) Bildvorschau
  const bildInput = byId("bild");
  const existingImg = document.querySelector("#bild + img");

  if (bildInput) {
    bildInput.addEventListener("change", () => {
      const file = bildInput.files[0];
      if (!file) return;

      const reader = new FileReader();
      reader.onload = e => {
        if (existingImg) {
          existingImg.src = e.target.result;
        } else {
          const img = document.createElement("img");
          img.classList.add("mt-4", "h-32", "object-cover", "rounded", "border");
          img.src = e.target.result;
          bildInput.insertAdjacentElement("afterend", img);
        }
      };
      reader.readAsDataURL(file);
    });
  }

  // 5) Kunden-Akkordeon
  document.querySelectorAll(".btn-toggle-customer").forEach(btn => {
    btn.addEventListener("click", () => {
      const details = btn.closest(".border-b")?.querySelector(".customer-details");
      if (details) toggleHidden(details);
    });
  });
}

function initCartUI() {
    console.log("initCartUI läuft");

  const cartForm = byId("cartForm");
  const totalEl = byId("cartTotal");
  if (!cartForm || !totalEl) return;

  const formatEUR = (n) => n.toFixed(2).replace(".", ",") + " €";

  function updateSubtotal(input) {
    const item = input.closest(".cart-item");
    if (!item) return;

    const price = Number(item.dataset.price || 0);
    const qty = Number(input.value || 1);

    const subtotalEl = item.querySelector(".item-subtotal");
    if (!subtotalEl) return;

    subtotalEl.textContent = formatEUR(price * qty);
  }

  function updateTotal() {
    let total = 0;
    document.querySelectorAll(".cart-item").forEach(item => {
      const price = Number(item.dataset.price || 0);
      const qtyInput = item.querySelector(".qty-input");
      const qty = Number(qtyInput?.value || 1);
      total += price * qty;
    });
    totalEl.textContent = formatEUR(total);
  }

  function clampQty(input) {
    if (!input) return;
    if (input.value === "" || Number(input.value) < 1) input.value = 1;
  }

  function save() {
    cartForm.submit();
  }

  // Plus
  document.querySelectorAll(".qty-plus").forEach(btn => {
    btn.addEventListener("click", () => {
      const input = byId(btn.dataset.target);
      if (!input) return;

      input.value = Number(input.value || 1) + 1;
      updateSubtotal(input);
      updateTotal();
      save();
    });
  });

  // Minus
  document.querySelectorAll(".qty-minus").forEach(btn => {
    btn.addEventListener("click", () => {
      const input = byId(btn.dataset.target);
      if (!input) return;

      const currentQty = Number(input.value || 1);
      const id = (btn.dataset.target || "").replace("qty-", "");

      if (currentQty <= 1) {
        if (confirm("Produkt entfernen?")) {
          window.location.href = "warenkorb.php?remove=" + encodeURIComponent(id);
        }
        return;
      }

      input.value = currentQty - 1;
      updateSubtotal(input);
      updateTotal();
      save();
    });
  });

  // Entfernen (Desktop-Button)
  document.querySelectorAll(".remove-item").forEach(btn => {
    btn.addEventListener("click", () => {
      const id = btn.dataset.id;
      if (!id) return;

      if (confirm("Produkt aus dem Warenkorb entfernen?")) {
        window.location.href = "warenkorb.php?remove=" + encodeURIComponent(id);
      }
    });
  });

  // Menge tippen: live aktualisieren (input) + speichern (change)
  document.querySelectorAll(".qty-input").forEach(input => {
    input.addEventListener("input", () => {
      clampQty(input);
      updateSubtotal(input);
      updateTotal();
    });

    input.addEventListener("change", () => {
      clampQty(input);
      updateSubtotal(input);
      updateTotal();
      save();
    });
  });

  updateTotal();
}

function initProductDetailsUI() {
  const colorButtons = document.querySelectorAll(".colorOption");
  const colorInput = byId("selectedColor");
  const mainImage = byId("mainImage");

  // Farbauswahl + Bildwechsel
  if (colorButtons.length > 0 && colorInput) {
    colorButtons.forEach(btn => {
      btn.addEventListener("click", () => {
        // UI reset
        colorButtons.forEach(b => b.classList.remove("ring", "ring-gray-900"));

        // UI setzen
        btn.classList.add("ring", "ring-gray-900");
        colorInput.value = btn.dataset.color || "";

        // Bild setzen
        const newImage = btn.dataset.image;
        if (newImage && mainImage) {
          mainImage.src = newImage;
        }

        // Optional: Warnung verstecken, falls sie sichtbar ist
        const cartWarning = byId("cartWarning");
        if (cartWarning && !cartWarning.classList.contains("hidden")) {
          cartWarning.classList.add("hidden");
        }
      });
    });
  }

  // Akkordeon
  const detailsToggle  = byId("detailsToggle");
  const detailsContent = byId("detailsContent");
  const detailsIcon    = byId("detailsIcon");

  if (detailsToggle && detailsContent && detailsIcon) {
    detailsToggle.addEventListener("click", () => {
      detailsContent.classList.toggle("hidden");
      detailsIcon.classList.toggle("rotate-45");
    });
  }

  // Warenkorb-Validierung
  const cartBtn     = byId("addToCartBtn");
  const sizeSelect  = byId("sizeSelect");
  const cartWarning = byId("cartWarning");

  const hasColors = colorButtons.length > 0;

  if (cartBtn && sizeSelect && cartWarning) {
    cartBtn.addEventListener("click", (e) => {
      const size  = sizeSelect.value;
      const color = colorInput ? colorInput.value : "";

      const needsColor = hasColors && !color;
      const needsSize  = !size;

      if (needsColor || needsSize) {
        e.preventDefault();

        if (needsColor && needsSize) {
          cartWarning.textContent = "Bitte zuerst Farbe und Größe auswählen.";
        } else if (needsColor) {
          cartWarning.textContent = "Bitte eine Farbe auswählen.";
        } else {
          cartWarning.textContent = "Bitte eine Größe auswählen.";
        }

        cartWarning.classList.remove("hidden");
        return;
      }

      cartWarning.classList.add("hidden");
    });
  }
}


// Minihelper für BackToTop-Button
function initBackToTop() {
  const backBtn = byId("backToTopBtn");
  if (!backBtn) return;

  window.addEventListener("scroll", () => {
    backBtn.classList.toggle("hidden", window.scrollY <= 300);
  });

  backBtn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
}

