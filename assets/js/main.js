/* JavaScript Document

TemplateMo 603 Nexaverse

https://templatemo.com/tm-603-nexaverse

*/

// Preloader Logic - More resilient and faster
const hideLoader = () => {
   const loader = document.getElementById('loadingScreen');
   if (loader && !loader.classList.contains('hidden')) {
      loader.classList.add('hidden');
   }
};

// Hide loader when page is fully loaded
window.addEventListener('load', hideLoader);

// Safety timeout: Hide loader after 2 seconds regardless of load state
// This prevents 404s or slow assets from hanging the experience
setTimeout(hideLoader, 2000);

// Also try to hide when DOM is ready if it's taking too long
document.addEventListener('DOMContentLoaded', () => {
   setTimeout(hideLoader, 1500); 
});

// Menu Item Click Handler
const menuItems = document.querySelectorAll('.menu-item');
const contentSections = document.querySelectorAll('.content-section');
const menuGrid = document.getElementById('menuGrid');
const mainHeader = document.getElementById('mainHeader');
const mainFooter = document.getElementById('mainFooter');
const homeWrapper = document.getElementById('homeWrapper');
let isTransitioning = false;

menuItems.forEach(item => {
   item.addEventListener('click', () => {
      if (isTransitioning) return;

      const sectionId = item.dataset.section;
      showSection(sectionId);
   });
});

function showSection(sectionId) {
   isTransitioning = true;

   // First, ensure all menu items are in visible state before transitioning
   menuItems.forEach((item) => {
      // Remove initial-load class
      item.classList.remove('initial-load');

      // Set to visible state explicitly
      item.style.opacity = '1';
      item.style.transform = 'translateY(0) scale(1)';
      item.style.animation = 'none';
   });

   // Force reflow to apply the visible state
   void menuGrid.offsetWidth;

   // Now apply staggered fade out transition
   menuItems.forEach((item, index) => {
      setTimeout(() => {
         item.style.transition = 'all 0.4s ease-out';
         item.style.opacity = '0';
         item.style.transform = 'translateY(40px) scale(0.9)';
      }, index * 50);
   });

   // Hide header and footer
   mainHeader.style.animation = 'none';
   mainHeader.style.opacity = '1';
   mainFooter.style.animation = 'none';
   mainFooter.style.opacity = '1';

   void mainHeader.offsetWidth;

   mainHeader.style.transition = 'opacity 0.4s ease';
   mainHeader.style.opacity = '0';
   mainFooter.style.transition = 'opacity 0.4s ease';
   mainFooter.style.opacity = '0';

   // Show content section after menu animation
   setTimeout(() => {
      homeWrapper.style.display = 'none';
      menuGrid.style.display = 'none';
      mainHeader.style.display = 'none';
      mainFooter.style.display = 'none';

      // Reset menu item styles for next time
      menuItems.forEach(item => {
         item.style.transition = '';
         item.style.opacity = '';
         item.style.transform = '';
         item.classList.remove('exit-up', 'visible');
      });

      const section = document.getElementById(sectionId);
      section.classList.add('active');

      if (typeof updateStickyNav === 'function') {
         updateStickyNav(sectionId);
      }

      // Animate stats if introduction section
      if (sectionId === 'introduction') {
         setTimeout(animateStats, 500);
      }

      isTransitioning = false;
   }, 550);
}

function backToMenu() {
   if (isTransitioning) return;
   isTransitioning = true;

   const activeSection = document.querySelector('.content-section.active');
   if (activeSection) {
      // Get fixed elements that need to fade out
      const sectionHeaderSmall = activeSection.querySelector('.section-header-small');
      const backBtn = activeSection.querySelector('.back-btn');

      // Step 1: Cancel the forwards animation so we can control opacity
      activeSection.style.animation = 'none';
      activeSection.style.opacity = '1'; // Reset to visible state first

      // Force reflow to apply the animation cancel
      void activeSection.offsetWidth;

      // Step 2: Now apply fade out transition to ALL elements
      activeSection.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      activeSection.style.opacity = '0';
      activeSection.style.transform = 'translateY(-20px)';

      if (sectionHeaderSmall) {
         sectionHeaderSmall.style.transition = 'opacity 0.5s ease';
         sectionHeaderSmall.style.opacity = '0';
      }
      if (backBtn) {
         backBtn.style.transition = 'opacity 0.5s ease';
         backBtn.style.opacity = '0';
      }

      // Step 3: Wait for complete fade out
      setTimeout(() => {
         // Hide section completely
         activeSection.classList.remove('active');
         activeSection.style.animation = '';
         activeSection.style.opacity = '';
         activeSection.style.transform = '';
         activeSection.style.transition = '';

         if (sectionHeaderSmall) {
            sectionHeaderSmall.style.opacity = '';
            sectionHeaderSmall.style.transition = '';
         }
         if (backBtn) {
            backBtn.style.opacity = '';
            backBtn.style.transition = '';
         }

         if (typeof updateStickyNav === 'function') {
            updateStickyNav('home');
         }

         // Step 4: Prepare menu elements (hidden initially)
         homeWrapper.style.display = 'flex';
         menuGrid.style.display = 'grid';
         mainHeader.style.display = 'block';
         mainFooter.style.display = 'block';

         // Cancel CSS animations to prevent re-triggering
         mainHeader.style.animation = 'none';
         mainFooter.style.animation = 'none';

         mainHeader.style.opacity = '0';
         mainHeader.style.transform = 'translateY(20px)';
         mainFooter.style.opacity = '0';

         menuItems.forEach(item => {
            item.classList.remove('exit-up', 'initial-load', 'return', 'visible');
            item.style.opacity = '0';
            item.style.transform = 'translateY(30px) scale(0.9)';
         });

         // Step 5: Brief pause then fade in menu
         setTimeout(() => {
            // Fade in header
            mainHeader.style.transition = 'all 0.5s ease';
            mainHeader.style.opacity = '1';
            mainHeader.style.transform = 'translateY(0)';

            // Fade in footer
            mainFooter.style.transition = 'all 0.5s ease';
            mainFooter.style.opacity = '1';

            // Staggered fade in for menu items
            menuItems.forEach((item, index) => {
               setTimeout(() => {
                  item.style.transition = 'all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
                  item.style.opacity = '1';
                  item.style.transform = 'translateY(0) scale(1)';
               }, index * 80);
            });

            // Step 6: Clean up after all animations complete
            setTimeout(() => {
               mainHeader.style.transition = '';
               mainHeader.style.transform = '';
               mainFooter.style.transition = '';

               menuItems.forEach(item => {
                  item.style.transition = '';
                  item.style.opacity = '';
                  item.style.transform = '';
                  item.classList.add('visible');
               });

               isTransitioning = false;
            }, 600);
         }, 150);
      }, 550);
   }
}

// Animate Stats
function animateStats() {
   const metricValues = document.querySelectorAll('.metric-value[data-target]');
   metricValues.forEach((el, index) => {
      setTimeout(() => {
         const target = parseInt(el.dataset.target);
         let current = 0;
         const increment = target / 40;
         const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
               current = target;
               clearInterval(timer);
            }
            el.textContent = Math.floor(current);
         }, 30);
      }, index * 200);
   });
}

// Tab Switching
function switchTab(btn, tabId) {
   document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
   btn.classList.add('active');

   document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
   document.getElementById(tabId).classList.add('active');
}

// Gallery Filter
function filterGallery(category, btn) {
   document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
   btn.classList.add('active');

   const items = document.querySelectorAll('.gallery-item');
   items.forEach(item => {
      if (category === 'all' || item.dataset.category === category) {
         item.style.display = 'block';
         item.style.animation = 'tabFade 0.4s ease-out';
      } else {
         item.style.display = 'none';
      }
   });
}

/* Program Modal Functions */
function openProgramModal(programId) {
    const modal = document.getElementById('programModal');
    const modalBody = document.getElementById('modalBody');
    const template = document.getElementById('tmpl-' + programId);

    if (modal && modalBody && template) {
        modalBody.innerHTML = template.innerHTML;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent scroll
    }
}

function closeProgramModal() {
    const modal = document.getElementById('programModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = ''; // Re-enable scroll
    }
}

// Close modal on Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeProgramModal();
});

/* Sticky Nav & Dynamic UI Logic */
const stickyNav = document.querySelector('.sticky-nav');
const stickyNavItems = document.querySelectorAll('.sticky-nav-item');

function updateStickyNav(target) {
    if (!stickyNav) return;

    stickyNavItems.forEach(item => {
        // Extract the target from onclick function call
        const onclickAttr = item.getAttribute('onclick');
        const match = onclickAttr.match(/'([^']+)'/);
        const itemTarget = match ? match[1] : null;

        if (itemTarget === target) {
            item.classList.add('active');
        } else {
            item.classList.remove('active');
        }
    });

    // Only show if we are NOT on home
    if (target === 'home' || !target) {
        stickyNav.classList.remove('visible');
    } else {
        stickyNav.classList.add('visible');
    }
}

function handleStickyNav(target) {
    if (isTransitioning) return;
    
    const activeSection = document.querySelector('.content-section.active');
    
    // If clicking home
    if (target === 'home') {
        if (activeSection) {
            backToMenu();
        }
        return;
    }

    // Direct section-to-section navigation
    if (activeSection) {
        if (activeSection.id === target) return;
        
        // Rapid switch
        activeSection.classList.remove('active');
        const nextSection = document.getElementById(target);
        if (nextSection) {
            nextSection.classList.add('active');
            updateStickyNav(target);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } else {
        // From menu grid to section
        showSection(target);
    }
}

function sendToWhatsApp() {
    const name = document.getElementById('contactName').value;
    const email = document.getElementById('contactEmail').value;
    const subject = document.getElementById('contactSubject').value;
    const message = document.getElementById('contactMessage').value;

    if (!name || !email || !message) {
        alert('Mohon lengkapi Nama, Email, dan Pesan Anda.');
        return;
    }

    const phoneNumber = "6281311423197";
    const waMessage = `Halo Tiga Fokus Utama,
Saya *${name}* (${email}).
*Subjek*: ${subject}
*Pesan*: ${message}`;

    const encodedMessage = encodeURIComponent(waMessage);
    const waUrl = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;

    window.open(waUrl, '_blank');
}

function sendToWhatsAppRegistration() {
    const name = document.getElementById('regName').value;
    const city = document.getElementById('regCity').value;
    const pkg = document.getElementById('regPackage').value;

    if (!name || !city || !pkg) {
        alert('Mohon lengkapi Nama, Kota, dan Pilih Paket.');
        return;
    }

    const phoneNumber = "6281311423197";
    const waMessage = `Halo Admin Volten,
Saya ingin mendaftar menjadi Agen Volten:
*Nama*: ${name}
*Kota*: ${city}
*Paket*: ${pkg}`;

    const encodedMessage = encodeURIComponent(waMessage);
    const waUrl = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;

    window.open(waUrl, '_blank');
}