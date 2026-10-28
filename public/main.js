document.addEventListener('DOMContentLoaded', () => {
  let cart = [];
  try {
    cart = JSON.parse(localStorage.getItem('kkm_cart')) || [];
    if (!Array.isArray(cart)) cart = [];
  } catch (e) {
    console.error('Error parsing cart from localStorage:', e);
    cart = [];
  }

  const isNodePort = window.location.port === '3000' || window.location.port === '3001';
  const API_CHECKOUT_URL = isNodePort ? '/api/checkout' : 'api.php?action=checkout';

  initHeaderScroll();
  initSearchOverlay();
  initCartDrawer();
  initHeroSlider();
  initCartState();
  if (document.getElementById('cart-page-table-body')) {
    renderCartPage();
  }

  function initHeaderScroll() {
    const header = document.getElementById('main-header');
    if (!header) return;

    window.addEventListener('scroll', () => {
      if (window.scrollY > 100) {
        header.classList.add('sticky');
      } else {
        header.classList.remove('sticky');
      }
    });
  }

  function initSearchOverlay() {
    const trigger = document.getElementById('search-trigger');
    const close = document.getElementById('search-overlay-close');
    const overlay = document.getElementById('search-overlay-box');
    const input = document.getElementById('search-overlay-input');
    const siteSearch = document.getElementById('site-search');

    const handleSearch = (q) => {
      const query = (q || '').trim();
      if (query) {
        window.location.href = `/products?q=${encodeURIComponent(query)}`;
      }
    };

    if (siteSearch) {
      siteSearch.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
          handleSearch(siteSearch.value);
        }
      });
    }

    if (trigger) {
      trigger.addEventListener('click', () => {
        if (siteSearch && siteSearch.value.trim()) {
          handleSearch(siteSearch.value);
        } else if (overlay && input) {
          overlay.classList.add('active');
          setTimeout(() => input.focus(), 300);
        }
      });
    }

    if (close && overlay) {
      close.addEventListener('click', () => {
        overlay.classList.remove('active');
      });
    }

    if (input) {
      input.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
          handleSearch(input.value);
        }
      });
    }
  }

  function initCartDrawer() {
    const trigger = document.getElementById('cart-drawer-trigger');
    const close = document.getElementById('cart-drawer-close-btn');
    const overlay = document.getElementById('cart-overlay');
    const panel = document.getElementById('cart-drawer-panel');

    if (!trigger || !panel || !close || !overlay) return;

    trigger.addEventListener('click', () => {
      panel.classList.add('active');
      overlay.classList.add('active');
    });

    const closeDrawer = () => {
      panel.classList.remove('active');
      overlay.classList.remove('active');
    };

    close.addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);
  }

  function initHeroSlider() {
    const slider = document.getElementById('hero-slider');
    if (!slider) return;

    const slides = slider.querySelectorAll('.slide');
    const dots = slider.querySelectorAll('.dot');
    if (slides.length === 0) return;
    const prevBtn = document.getElementById('slide-prev-btn');
    const nextBtn = document.getElementById('slide-next-btn');
    let currentSlide = 0;
    let slideInterval;

    const showSlide = (n) => {
      slides[currentSlide].classList.remove('active');
      dots[currentSlide].classList.remove('active');

      currentSlide = (n + slides.length) % slides.length;

      slides[currentSlide].classList.add('active');
      dots[currentSlide].classList.add('active');
    };

    const nextSlide = () => showSlide(currentSlide + 1);
    const prevSlide = () => showSlide(currentSlide - 1);

    if (prevBtn) prevBtn.addEventListener('click', () => {
      prevSlide();
      resetInterval();
    });

    if (nextBtn) nextBtn.addEventListener('click', () => {
      nextSlide();
      resetInterval();
    });

    dots.forEach((dot, idx) => {
      dot.addEventListener('click', () => {
        showSlide(idx);
        resetInterval();
      });
    });

    const startInterval = () => {
      slideInterval = setInterval(nextSlide, 5000);
    };

    const resetInterval = () => {
      clearInterval(slideInterval);
      startInterval();
    };

    startInterval();
  }

  function initCartState() {
    updateCartUI();

    const authOverlay = document.getElementById('auth-modal-overlay');
    const authCancelBtn = document.getElementById('auth-modal-cancel-btn');

    const showAuthModal = () => {
      if (authOverlay) {
        authOverlay.style.display = 'flex';
      } else {
        window.location.href = 'login.php';
      }
    };

    const closeAuthModal = () => {
      if (authOverlay) {
        authOverlay.style.display = 'none';
      }
    };

    if (authCancelBtn) {
      authCancelBtn.addEventListener('click', closeAuthModal);
    }
    if (authOverlay) {
      authOverlay.addEventListener('click', (e) => {
        if (e.target === authOverlay) closeAuthModal();
      });
    }

    document.addEventListener('click', (e) => {
      const btn = e.target.closest('.add-to-cart-btn');
      if (btn) {
        if (document.body.dataset.authenticated !== 'true') {
          showAuthModal();
          return;
        }
        const id = parseInt(btn.dataset.id);
        const name = btn.dataset.name;
        const price = parseFloat(btn.dataset.price);
        const image = btn.dataset.image;

        addToCart(id, name, price, image, 1);
      }
    });

    const detailAddBtn = document.getElementById('add-to-cart-detail-btn');
    if (detailAddBtn) {
      detailAddBtn.addEventListener('click', () => {
        if (document.body.dataset.authenticated !== 'true') {
          showAuthModal();
          return;
        }
        const id = parseInt(detailAddBtn.dataset.id);
        const name = detailAddBtn.dataset.name;
        const price = parseFloat(detailAddBtn.dataset.price);
        const image = detailAddBtn.dataset.image;

        const qtyInput = document.getElementById('detail-qty-val');
        const quantity = qtyInput ? parseInt(qtyInput.value) : 1;

        addToCart(id, name, price, image, quantity);
      });
    }
  }

  function addToCart(id, name, price, image, quantity = 1) {
    const existingIndex = cart.findIndex(item => item.id === id);
    if (existingIndex > -1) {
      cart[existingIndex].quantity += quantity;
    } else {
      cart.push({ id, name, price, image, quantity });
    }

    saveCart();
    updateCartUI();
    showToast(`Đã thêm ${quantity} sản phẩm vào giỏ hàng!`);

    const panel = document.getElementById('cart-drawer-panel');
    const overlay = document.getElementById('cart-overlay');
    if (panel && overlay) {
      panel.classList.add('active');
      overlay.classList.add('active');
    }
  }

  function saveCart() {
    localStorage.setItem('kkm_cart', JSON.stringify(cart));
  }

  function updateCartUI() {
    const badge = document.getElementById('cart-badge-count');
    const totalCount = cart.reduce((sum, item) => sum + item.quantity, 0);
    if (badge) badge.textContent = totalCount;

    const drawerList = document.getElementById('cart-drawer-list');
    const drawerSubtotal = document.getElementById('cart-drawer-subtotal');
    const drawerTotal = document.getElementById('cart-drawer-total-price');

    if (drawerList) {
      if (cart.length === 0) {
        drawerList.innerHTML = `
          <div style="text-align:center; padding: 48px 0; color: var(--muted);">
            <i class="fa-solid fa-bag-shopping" style="font-size: 42px; margin-bottom: 16px; color: var(--olive); display:block;"></i>
            <p style="font-size:15px">Giỏ hàng đang trống. Hãy chọn món đồ bạn yêu thích!</p>
          </div>
        `;
        if (drawerSubtotal) drawerSubtotal.textContent = '0 ₫';
        if (drawerTotal) drawerTotal.textContent = '0 ₫';
      } else {
        let listHtml = '';
        let totalPrice = 0;

        cart.forEach(item => {
          const itemTotal = item.price * item.quantity;
          totalPrice += itemTotal;

          listHtml += `
            <div class="kkm-drawer-item">
              <img class="kkm-drawer-item-img" src="${item.image ? (item.image.startsWith('http') ? item.image : '/images/' + item.image) : '/images/kkm_prod_1.jpg'}" alt="${item.name}">
              <div class="kkm-drawer-item-info">
                <div class="kkm-drawer-item-name" title="${item.name}">${item.name}</div>
                <div class="kkm-drawer-item-price">${formatMoney(item.price)} ₫</div>
                <div class="kkm-drawer-qty-row">
                  <button type="button" class="kkm-qty-btn" onclick="adjustCartQty(${item.id}, -1)">&minus;</button>
                  <span class="kkm-qty-val">${item.quantity}</span>
                  <button type="button" class="kkm-qty-btn" onclick="adjustCartQty(${item.id}, 1)">&plus;</button>
                  <button type="button" class="kkm-drawer-item-del" onclick="removeCartItem(${item.id})">Xóa</button>
                </div>
              </div>
            </div>
          `;
        });

        drawerList.innerHTML = listHtml;
        if (drawerSubtotal) drawerSubtotal.textContent = formatMoney(totalPrice) + ' ₫';
        if (drawerTotal) drawerTotal.textContent = formatMoney(totalPrice) + ' ₫';
      }
    }
  }

  function formatMoney(number) {
    return new Intl.NumberFormat('vi-VN').format(number);
  }

  window.clearCartState = function () {
    cart = [];
    saveCart();
    updateCartUI();
    if (document.getElementById('cart-page-table-body')) {
      renderCartPage();
    }
  };

  window.adjustCartQty = function (id, change) {
      const index = cart.findIndex(item => item.id === id);
      if (index > -1) {
        cart[index].quantity += change;
        if (cart[index].quantity <= 0) {
          cart.splice(index, 1);
        }
        saveCart();
        updateCartUI();
        if (document.getElementById('cart-page-table-body')) renderCartPage();
      }
  };

  window.removeCartItem = function (id) {
      const index = cart.findIndex(item => item.id === id);
      if (index > -1) {
        showToast(`Đã xóa ${cart[index].name} khỏi giỏ hàng.`);
        cart.splice(index, 1);
        saveCart();
        updateCartUI();
        if (document.getElementById('cart-page-table-body')) renderCartPage();
      }
  };

  window.clearFullCart = function () {
      if (confirm('Bạn có chắc chắn muốn xóa toàn bộ sản phẩm trong giỏ hàng?')) {
        cart = [];
        saveCart();
        updateCartUI();
        if (document.getElementById('cart-page-table-body')) renderCartPage();
        showToast('Đã xóa sạch giỏ hàng!');
      }
  };

  function renderCartPage() {
    const tableBody = document.getElementById('cart-page-table-body');
    const activeLayout = document.getElementById('cart-active-layout');
    const emptyLayout = document.getElementById('cart-empty-layout');
    const subtotalText = document.getElementById('checkout-subtotal');
    const totalText = document.getElementById('checkout-total');

    if (!tableBody || !activeLayout || !emptyLayout || !subtotalText || !totalText) return;

    if (cart.length === 0) {
      activeLayout.style.display = 'none';
      emptyLayout.style.display = 'block';
    } else {
      activeLayout.style.display = 'grid';
      emptyLayout.style.display = 'none';

      let tableHtml = '';
      let subtotal = 0;

      cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;

        tableHtml += `
          <tr>
            <td>
              <div style="display:flex; align-items:center; gap: 15px;">
                <div class="cart-item-img" style="width: 60px; height: 60px; flex-shrink:0; overflow:hidden; border-radius:6px; display:flex; align-items:center; justify-content:center;">
                  ${item.image ? `<img src="images/${item.image}" alt="${item.name}" style="width:100%; height:100%; object-fit:cover; display:block;">` : `<i class="fa-solid fa-bottle-droplet" style="color: var(--primary-color); font-size:24px;"></i>`}
                </div>
                <div>
                  <a href="product.php?id=${item.id}" style="font-weight:600; color:var(--primary-color); font-size:14px; line-height: 1.4; display:block;">${item.name}</a>
                </div>
              </div>
            </td>
            <td style="text-align: center; font-weight:600; font-size:14px;">${formatMoney(item.price)}đ</td>
            <td style="text-align: center;">
              <div class="quantity-selector" style="display:inline-flex; padding:5px 10px;">
                <button type="button" class="qty-btn" onclick="adjustCartQty(${item.id}, -1)">-</button>
                <input type="text" class="qty-input" value="${item.quantity}" style="width:30px;" readonly>
                <button type="button" class="qty-btn" onclick="adjustCartQty(${item.id}, 1)">+</button>
              </div>
            </td>
            <td style="text-align: right; font-weight: 700; color: var(--accent-dark); font-size:14px;">${formatMoney(itemTotal)}đ</td>
            <td style="text-align: right; padding-left: 15px;">
              <button type="button" style="background:transparent; color:var(--color-error); cursor:pointer;" onclick="removeCartItem(${item.id})">
                <i class="fa-solid fa-xmark" style="font-size:18px;"></i>
              </button>
            </td>
          </tr>
        `;
      });

      tableBody.innerHTML = tableHtml;
      subtotalText.textContent = formatMoney(subtotal) + 'đ';
      totalText.textContent = formatMoney(subtotal) + 'đ';
    }
  }

  let toastTimer;
  function showToast(message) {
    const toast = document.getElementById('toast');
    if (toast) {
      toast.innerHTML = `<i class="fa-solid fa-circle-check" style="margin-right:8px; color:#c9dcaf;"></i> <span>${message}</span>`;
      toast.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => {
        toast.classList.remove('show');
      }, 2800);
      return;
    }

    const container = document.getElementById('toast-notifications');
    if (!container) return;

    const toastEl = document.createElement('div');
    toastEl.className = 'toast';
    toastEl.innerHTML = `<i class="fa-solid fa-circle-check" style="color:var(--accent-color);"></i> <span>${message}</span>`;

    container.appendChild(toastEl);

    setTimeout(() => {
      toastEl.style.animation = 'fadeIn 0.3s reverse';
      setTimeout(() => toastEl.remove(), 300);
    }, 3500);
  }
});
