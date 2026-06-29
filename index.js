// <!-- ======================== header =========================== -->

/* scroll */
window.addEventListener("scroll", () => {
  document
    .getElementById("header")
    .classList.toggle("scrolled", window.scrollY > 50);
});

/* mobile toggle */
function toggleMenu() {
  document.getElementById("nav").classList.toggle("active");
  document.getElementById("overlay").classList.toggle("active");
  document.getElementById("hamburger").classList.toggle("active");
}

/* indicator */
const links = document.querySelectorAll(".nav-link");
const indicator = document.getElementById("indicator");

function moveIndicator(el) {
  indicator.style.width = el.offsetWidth + "px";
  indicator.style.left = el.offsetLeft + "px";
}

links.forEach((link) => {
  link.addEventListener("mouseenter", () => {
    moveIndicator(link);
  });
});

window.addEventListener("load", () => {
  moveIndicator(document.querySelector(".nav-link.active"));
});

// ======================== hero slider functionality ===========================
let slides = document.querySelectorAll(".hero-slide");
let dots = document.querySelectorAll(".hero-dot");
let index = 0;

function showSlide(i) {
  slides.forEach((s) => s.classList.remove("active"));
  dots.forEach((d) => d.classList.remove("active"));

  slides[i].classList.add("active");
  dots[i].classList.add("active");
}

setInterval(() => {
  index = (index + 1) % slides.length;
  showSlide(index);
}, 4000);

dots.forEach((dot, i) => {
  dot.addEventListener("click", () => {
    index = i;
    showSlide(i);
  });
});

// ======================== JavaScript for the smart benefits functionality ===========================
const section = document.querySelector("#benefits");
const header = document.querySelector(".benefits-header");
const cards = document.querySelectorAll(".benefits-card");

/* initial stack */
cards.forEach((card) => {
  card.classList.add("stack");
});

const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        // heading reveal
        header.classList.add("show");

        // cards animation
        cards.forEach((card, index) => {
          setTimeout(() => {
            // REMOVE stack class
            card.classList.remove("stack");

            // ADD final state
            card.classList.add("show");
          }, index * 450);
        });
      }
    });
  },
  { threshold: 0.55 },
);

observer.observe(section);

// /*   <!-- ======================== process =========================== --> */
const steps = document.querySelectorAll(".process-step");
const path = document.getElementById("processProgress");
const container = document.querySelector(".process-container");

const length = path.getTotalLength();

path.style.strokeDasharray = length;
path.style.strokeDashoffset = length;

function update() {
  /* SECTION BASED PROGRESS */
  const rect = container.getBoundingClientRect();

  const windowHeight = window.innerHeight;

  const sectionStart = rect.top;
  const sectionHeight = rect.height;

  let progress = (windowHeight - sectionStart) / (sectionHeight + windowHeight);

  progress = Math.max(0, Math.min(progress, 1));

  path.style.strokeDashoffset = length * (1 - progress);

  /* ACTIVE CARD */
  let center = window.innerHeight / 2;
  let activeIndex = 0;
  let minDist = Infinity;

  steps.forEach((step, i) => {
    const rect = step.getBoundingClientRect();

    let dist = Math.abs(rect.top - center);

    if (dist < minDist) {
      minDist = dist;
      activeIndex = i;
    }
  });

  steps.forEach((step, i) => {
    step.classList.toggle("active", i === activeIndex);
  });
}

window.addEventListener("scroll", update);
window.addEventListener("resize", update);

update();

// <!-- ======================== let's work =========================== -->

// <!-- ======================== Blog = popular insurance plan =========================== -->

const plans = [
  {
    image: "assets/money-plan.png",
    overlay: "Life Protection",
    sub: "Future Security For Your Family",
    subtitle: "FINANCIAL SECURITY",
    title: "Protect Your Family",
    desc: "Secure your loved ones with long-term financial confidence and premium protection plans.",
    features: ["₹50 Lakhs Coverage", "Tax Saving Benefits"],
  },

  {
    image: "assets/health-insurance.png",
    overlay: "Health Insurance",
    sub: "Complete Medical Support",
    subtitle: "HEALTH COVERAGE",
    title: "Healthcare Without Stress",
    desc: "Premium healthcare coverage with cashless hospitals and emergency support.",
    features: ["Cashless Hospitals", "24/7 Emergency Support"],
  },

  {
    image: "assets/retirement.png",
    overlay: "Retirement Plan",
    sub: "Future Lifestyle Security",
    subtitle: "RETIREMENT BENEFITS",
    title: "Retire With Freedom",
    desc: "Build a stable retirement lifestyle with guaranteed long-term growth.",
    features: ["Guaranteed Returns", "Monthly Pension Benefits"],
  },

  {
    image: "assets/child.png",
    overlay: "Child Future",
    sub: "Education & Goal Security",
    subtitle: "CHILD FUTURE PLAN",
    title: "Secure Every Dream",
    desc: "Protect your child’s education and milestones with smart future planning.",
    features: ["Education Security", "Milestone Benefits"],
  },
];

const imageCard = document.getElementById("imageCard");
const planImage = document.getElementById("planImage");
const overlayTitle = document.getElementById("overlayTitle");
const overlaySub = document.getElementById("overlaySub");
const contentBox = document.getElementById("contentBox");
const progress = document.querySelectorAll(".progress span");
const heading = document.getElementById("mainHeading");

let current = -1;

/* UPDATE PLAN */
function updatePlan(index) {
  const plan = plans[index];

  imageCard.classList.remove("active");

  setTimeout(() => {
    planImage.src = plan.image;
    overlayTitle.innerHTML = plan.overlay;
    overlaySub.innerHTML = plan.sub;
    imageCard.classList.add("active");
  }, 180);

  /* CONTENT */
  contentBox.style.opacity = 0;

  setTimeout(() => {
    contentBox.innerHTML = `
<div class="plan-content active">
<div class="subtitle">${plan.subtitle}</div>
<div class="plan-title">${plan.title}</div>
<div class="plan-desc">${plan.desc}</div>
<div class="features">
${plan.features
  .map(
    (item, i) => `
<div class="feature" style="animation-delay:${i * 0.15}s">
<div class="icon"></div>
<span>${item}</span>
</div>
`,
  )
  .join("")}
</div>
</div>
`;
    contentBox.style.opacity = 1;
  }, 120);

  /* PROGRESS */
  progress.forEach((dot, i) => {
    dot.classList.toggle("active", i === index);
  });
}

/* INIT */
updatePlan(0);

/* =========================
SCROLL EFFECT (INSURANCE SECTION FIX)
========================= */
window.addEventListener("scroll", () => {
  const section = document.querySelector(".insurance-section");
  if (!section) return;

  const rect = section.getBoundingClientRect();

  /* SHOW SECTION ANIMATION */
  if (rect.top < window.innerHeight * 0.7) {
    heading.classList.add("show");
    imageCard.classList.add("show");
  }

  /* CALCULATE SCROLL FOR SLIDES (Desktop & Mobile dono ke liye) */
  let scrollY = window.scrollY - section.offsetTop;
  if (scrollY < 0) scrollY = 0;

  const isMobile = window.innerWidth <= 900;
  // Mobile par thoda jaldi slide hoga, PC par aaram se
  let perSlide = isMobile
    ? window.innerHeight * 0.55
    : window.innerHeight * 0.9;

  let index = Math.floor(scrollY / perSlide);

  if (index < 0) index = 0;
  if (index > plans.length - 1) index = plans.length - 1;

  /* UPDATE PLAN JAISE HI INDEX CHANGE HO */
  if (index !== current) {
    current = index;
    updatePlan(index);

    /* IMAGE POP ANIMATION */
    imageCard.animate(
      [
        { transform: "scale(1)" },
        { transform: "scale(1.04)" },
        { transform: "scale(1)" },
      ],
      {
        duration: 700,
        easing: "cubic-bezier(.19,1,.22,1)",
      },
    );
  }
});

// <!-- ======================== service  =========================== -->

// INTERSECTION OBSERVER - Animation triggers when section enters viewport
const observerOptions = {
  threshold: 0.2,
  rootMargin: "0px 0px -100px 0px",
};

const serviceobserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      // Add animate class to trigger animation
      entry.target.classList.add("animate");
      // Stop observing after animation starts
      serviceobserver.unobserve(entry.target);
    }
  });
}, observerOptions);

// Observe all service cards
document.querySelectorAll(".service-card").forEach((card) => {
  serviceobserver.observe(card);
});

// Read more click handler
document.querySelectorAll(".read-more").forEach((link) => {
  link.addEventListener("click", function (e) {
    e.preventDefault();
    const serviceTitle =
      this.closest(".service-card").querySelector("h3").textContent;
    console.log("Exploring service:", serviceTitle);
    alert(`Redirecting to ${serviceTitle} details...`);
  });
});

// ========================== KHUSBU JS ==========================
(function () {
  // FAQ Accordion
  document.querySelectorAll(".faqQuestion").forEach((button) => {
    button.addEventListener("click", () => {
      const faqItem = button.parentElement;
      const isActive = faqItem.classList.contains("active");
      document.querySelectorAll(".faqItem").forEach((item) => {
        if (item !== faqItem && item.classList.contains("active")) {
          item.classList.remove("active");
        }
      });
      if (!isActive) faqItem.classList.add("active");
      else faqItem.classList.remove("active");
    });
  });

  function equalizeFaqQuestionHeights() {
    if (window.innerWidth < 768) {
      document.querySelectorAll(".faqQuestion").forEach((q) => {
        q.style.height = "";
      });
      return;
    }
    const questions = document.querySelectorAll(".faqQuestion");
    if (!questions.length) return;
    questions.forEach((q) => {
      q.style.height = "";
    });
    let maxHeight = 0;
    questions.forEach((q) => {
      const h = q.offsetHeight;
      if (h > maxHeight) maxHeight = h;
    });
    if (maxHeight > 0)
      questions.forEach((q) => {
        q.style.height = maxHeight + "px";
      });
  }

  // Helper: check mobile/tablet (≤768px) to disable all GSAP scroll & entry animations
  const isMobileOrTablet = () => window.innerWidth <= 768;

  // For desktop equal card heights
  function equalizeCardHeights() {
    if (!isMobileOrTablet()) {
      const cards = document.querySelectorAll(".spreadSection .premiumPod");
      if (cards.length === 0) return;
      let maxHeight = 0;
      cards.forEach((card) => {
        card.style.height = "";
        const h = card.offsetHeight;
        maxHeight = Math.max(maxHeight, h);
      });
      cards.forEach((card) => {
        card.style.height = maxHeight + "px";
      });
    } else {
      document
        .querySelectorAll(".spreadSection .premiumPod")
        .forEach((card) => {
          card.style.height = "";
        });
    }
  }

  let activeTimeline = null;

  function initDesktopSpread() {
    // On mobile/tablet: kill all ScrollTriggers, reset inline transforms, and exit
    if (isMobileOrTablet()) {
      if (activeTimeline) {
        activeTimeline.kill();
        activeTimeline = null;
      }
      ScrollTrigger.getAll().forEach((trigger) => {
        if (trigger.vars && trigger.vars.trigger === ".spreadSection")
          trigger.kill();
      });
      // Reset any GSAP inline styles from previous desktop state
      gsap.set("#spreadPod1, #spreadPod2, #spreadPod3", {
        clearProps: "x,y,scale",
      });
      equalizeCardHeights();
      return;
    }

    // Desktop: full spread animation
    equalizeCardHeights();

    gsap.set("#spreadPod1", { x: 0, y: 0, scale: 1 });
    gsap.set("#spreadPod2", { x: 0, y: 0, scale: 0.95 });
    gsap.set("#spreadPod3", { x: 0, y: 0, scale: 0.9 });

    let spreadDistance = 390;
    if (window.innerWidth < 1024) spreadDistance = 280;
    if (window.innerWidth < 900) spreadDistance = 230;

    // kill existing triggers to avoid duplication
    ScrollTrigger.getAll().forEach((trigger) => {
      if (trigger.vars && trigger.vars.trigger === ".spreadSection")
        trigger.kill();
    });
    if (activeTimeline) activeTimeline.kill();

    const tl = gsap.timeline({
      scrollTrigger: {
        trigger: ".spreadSection",
        start: "top top",
        end: "bottom bottom",
        scrub: 1.2,
        invalidateOnRefresh: true,
      },
    });
    tl.to(
      "#spreadPod1",
      { x: -spreadDistance, y: 0, scale: 1, duration: 2.2, ease: "power2.out" },
      0,
    )
      .to(
        "#spreadPod2",
        { x: 0, y: 0, scale: 1, duration: 2.2, ease: "power2.out" },
        0,
      )
      .to(
        "#spreadPod3",
        {
          x: spreadDistance,
          y: 0,
          scale: 1,
          duration: 2.2,
          ease: "power2.out",
        },
        0,
      );
    activeTimeline = tl;
  }

  // Initial setup
  equalizeFaqQuestionHeights();
  initDesktopSpread();

  // Entry animation only for desktop
  if (!isMobileOrTablet()) {
    gsap.fromTo(
      ".premiumPod",
      { opacity: 0, y: 20 },
      {
        opacity: 1,
        y: 0,
        duration: 0.6,
        stagger: 0.1,
        ease: "power2.out",
        clearProps: "opacity",
      },
    );
  } else {
    // Ensure all premiumPods are fully visible with no opacity animation
    gsap.set(".premiumPod", { opacity: 1, y: 0, clearProps: "all" });
  }

  // Resize handler
  let resizeTimer;
  window.addEventListener("resize", () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      equalizeFaqQuestionHeights();
      // Kill previous GSAP animations & ScrollTrigger for testimonial
      ScrollTrigger.getAll().forEach((trigger) => {
        if (trigger.vars && trigger.vars.trigger === ".spreadSection")
          trigger.kill();
      });
      if (activeTimeline) {
        activeTimeline.kill();
        activeTimeline = null;
      }
      gsap.set("#spreadPod1, #spreadPod2, #spreadPod3", {
        clearProps: "x,y,scale",
      });
      equalizeCardHeights();
      initDesktopSpread();

      if (!isMobileOrTablet()) {
        gsap.fromTo(
          ".premiumPod",
          { opacity: 0, y: 20 },
          {
            opacity: 1,
            y: 0,
            duration: 0.6,
            stagger: 0.1,
            ease: "power2.out",
            clearProps: "opacity",
          },
        );
      } else {
        gsap.set(".premiumPod", { opacity: 1, y: 0, clearProps: "all" });
      }
      ScrollTrigger.refresh();
    }, 150);
  });

  window.addEventListener("load", () => {
    equalizeFaqQuestionHeights();
    equalizeCardHeights();
    ScrollTrigger.refresh();
  });

  window.addEventListener("orientationchange", () => {
    setTimeout(() => {
      equalizeFaqQuestionHeights();
      equalizeCardHeights();
      ScrollTrigger.refresh();
    }, 60);
  });
})();

// <!-- ======================== let's work =========================== -->

(function () {
  const section = document.querySelector(".collaboration-section");
  const leftCard = document.getElementById("leftWrapper");
  const rightCard = document.getElementById("rightWrapper");
  if (section && leftCard && rightCard && window.innerWidth > 992) {
    section.addEventListener("mousemove", (e) => {
      const rect = section.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;
      leftCard.style.transform = `rotateX(${-y * 0.04}deg) rotateY(${x * 0.04}deg)`;
      rightCard.style.transform = `translateX(${x * 0.015}px) translateY(${y * 0.015}px)`;
    });
    section.addEventListener("mouseleave", () => {
      leftCard.style.transform = "rotateX(0deg) rotateY(0deg)";
      rightCard.style.transform = "translateX(0px) translateY(0px)";
    });
  }
})();
/* [JAVASCRIPT] 1. INTERACTIVE MOUSE 3D EFFECT - END */

// /* ======================================= contact ======================================= */

const contactObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("contact-show");
      }
    });
  },
  {
    threshold: 0.25,
  },
);

document
  .querySelectorAll(".contact-info, .contact-form-wrapper")
  .forEach((el) => {
    contactObserver.observe(el);
  });
