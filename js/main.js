function addToCart(id, name, price) {
  if (!id) return;

  fetch('ajax/add-to-cart.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      product_id: id,
      quantity: 1
    })
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        showNotification(`${name} added to cart!`);
        updateCartCount();
      } else {
        showNotification('Please login to add items to cart', 'error');
        window.location.href = 'login.php';
      }
    })
    .catch(error => {
      console.error('Error:', error);
      showNotification('Error adding to cart', 'error');
    });
}

function addProductToCart() {
  const size = document.getElementById('size')?.value;
  const color = document.getElementById('color')?.value;
  const quantity = parseInt(document.getElementById('quantity')?.value || 1);
  const productId = document.querySelector('[data-product-id]')?.dataset.productId;

  if (!size || !color || quantity < 1) {
    showNotification('Please select size, color, and quantity', 'error');
    return;
  }

  fetch('ajax/add-to-cart.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      product_id: productId,
      quantity: quantity
    })
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        showNotification('Product added to cart!');
        updateCartCount();
      } else {
        showNotification('Please login to add items to cart', 'error');
        window.location.href = 'login.php';
      }
    })
    .catch(error => {
      console.error('Error:', error);
      showNotification('Error adding to cart', 'error');
    });
}

function updateCartCount() {
  const cartCountElements = document.querySelectorAll('#cartCount');
  fetch('ajax/get-cart-count.php')
    .then(response => response.json())
    .then(data => {
      cartCountElements.forEach(el => (el.textContent = data.count || 0));
    })
    .catch(error => console.error('Error:', error));
}

function increaseQty(cartId) {
  updateQty(cartId, 1);
}

function decreaseQty(cartId) {
  updateQty(cartId, -1);
}

function updateQty(cartId, change) {
  const input = document.querySelector(`input[onchange*="${cartId}"]`);
  if (!input) return;
  const currentQty = parseInt(input.value);
  const newQty = currentQty + change;

  if (newQty > 0) {
    updateQuantity(cartId, newQty);
  }
}

function updateQuantity(cartId, quantity) {
  fetch('ajax/update-cart.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      cart_id: cartId,
      quantity: parseInt(quantity)
    })
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      }
    })
    .catch(error => console.error('Error:', error));
}

function removeFromCart(cartId) {
  if (confirm('Are you sure you want to remove this item?')) {
    fetch('ajax/remove-cart.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        cart_id: cartId
      })
    })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          location.reload();
        }
      })
      .catch(error => console.error('Error:', error));
  }
}

function proceedToCheckout() {
  window.location.href = 'checkout.php';
}

function applyPromo() {
  const promoCode = document.getElementById('promoCode')?.value;
  if (promoCode?.trim()) {
    showNotification(`Promo code "${promoCode}" applied!`);
  } else {
    showNotification('Please enter a promo code', 'error');
  }
}

function changeImage(thumbnail) {
  const mainImage = document.getElementById('mainImage');
  if (mainImage) {
    mainImage.src = thumbnail.src;
  }
}

function switchSection(id, e) {
  e.preventDefault();
  document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.admin-link').forEach(l => l.classList.remove('active'));
  const section = document.getElementById(id);
  if (section) {
    section.classList.add('active');
    e.target.classList.add('active');
  }
}

function toggleProductForm() {
  const form = document.getElementById('addProductForm');
  if (form) {
    form.classList.toggle('hidden');
  }
}

function toggleEditForm() {
  const form = document.getElementById('editProductForm');
  if (form) {
    form.classList.toggle('hidden');
  }
}

function populateEditForm(product) {
  document.getElementById('editProductId').value = product.id;
  document.getElementById('editProductName').value = product.name;
  document.getElementById('editProductCategory').value = product.category;
  document.getElementById('editProductPrice').value = product.price;
  document.getElementById('editProductStock').value = product.stock;
  document.getElementById('editProductDescription').value = product.description;
  document.getElementById('editProductForm').classList.remove('hidden');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function changeSort(value) {
  const url = new URL(window.location);
  url.searchParams.set('sort', value);
  window.location.href = url.toString();
}

function resetFilters() {
  window.location.href = 'products.php';
}

function validateEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

function checkPasswordStrength(password) {
  let strength = 0;
  if (password.length >= 8) strength++;
  if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
  if (/[0-9]/.test(password)) strength++;
  if (/[^a-zA-Z0-9]/.test(password)) strength++;
  return strength;
}

function showNotification(message, type = 'success') {
  const notification = document.createElement('div');
  notification.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: ${type === 'success' ? '#2ecc71' : '#e74c3c'};
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 0.5rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    z-index: 10000;
    animation: slideIn 0.3s ease;
    font-weight: 500;
  `;
  const icon = type === 'success' ? '✔' : '✖';
  notification.innerHTML = `<span style="margin-right: 8px;">${icon}</span>${message}`;
  document.body.appendChild(notification);

  setTimeout(() => {
    notification.style.animation = 'slideOut 0.3s ease';
    setTimeout(() => notification.remove(), 300);
  }, 3000);
}

function setupMobileMenu() {
  const menuToggle = document.getElementById('menuToggle');
  const navMenu = document.getElementById('navMenu');

  if (!menuToggle || !navMenu) return;

  menuToggle.addEventListener('click', () => {
    navMenu.classList.toggle('active');
  });

  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
      navMenu.classList.remove('active');
    });
  });

  document.addEventListener('click', e => {
    if (!navMenu.contains(e.target) && !menuToggle.contains(e.target)) {
      navMenu.classList.remove('active');
    }
  });
}

function setupProductFilters() {
  document.querySelectorAll('.category-filter').forEach(checkbox => {
    checkbox.addEventListener('change', () => {
      const category = checkbox.value;
      window.location.href = 'products.php?category=' + encodeURIComponent(category);
    });
  });

  document.querySelectorAll('.price-filter').forEach(radio => {
    radio.addEventListener('change', () => {
      const price = radio.value;
      const url = new URL(window.location);
      url.searchParams.set('price', price);
      window.location.href = url.toString();
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {

  setupMobileMenu();
  updateCartCount();

  const currentPage = document.body.getAttribute('data-page');

  if (currentPage === 'products') {
    setupProductFilters();
  }

  if (currentPage === 'checkout') {
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
      checkoutForm.addEventListener('submit', e => {
        const email = document.getElementById('email').value;

        if (!validateEmail(email)) {
          e.preventDefault();
          showNotification('Please enter a valid email address', 'error');
          return;
        }

      });
    }
  }

  if (currentPage === 'contact') {
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
      contactForm.addEventListener('submit', e => {
        const name = document.getElementById('name').value;
        const message = document.getElementById('message').value;
        const subject = document.getElementById('subject').value;
        let isValid = true;

        if (name.length < 2) {
          showNotification('Name must be at least 2 characters long', 'error');
          isValid = false;
        }

        if (message.length < 10) {
          showNotification('Message must be at least 10 characters long', 'error');
          isValid = false;
        }

        if (!subject) {
          showNotification('Please select a subject', 'error');
          isValid = false;
        }

        if (!isValid) {
          e.preventDefault();
        }
      });
    }
  }

  if (currentPage === 'newsletter') {
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
      newsletterForm.addEventListener('submit', e => {
        e.preventDefault();
        showNotification('Thank you for subscribing!');
        newsletterForm.reset();
      });
    }
  }

  if (currentPage === 'login') {
    setupAuthToggle();
  }
});

function setupAuthToggle() {
  const toggleLink = document.getElementById('toggleLink');
  const loginForm = document.getElementById('loginForm');
  const registerForm = document.getElementById('registerForm');

  if (!toggleLink || !loginForm || !registerForm) return;

  const authTitle = document.querySelector('.auth-header h2');
  const authSubtitle = document.querySelector('.auth-header p');
  const pageTitle = document.getElementById('pageTitle');
  const pageSubtitle = document.getElementById('pageSubtitle');
  let isLogin = true;

  function handleToggle(e) {
    e.preventDefault();
    isLogin = !isLogin;

    if (isLogin) {
      loginForm.classList.remove('hidden');
      registerForm.classList.add('hidden');
      if (authTitle) authTitle.textContent = 'Welcome Back';
      if (authSubtitle) authSubtitle.textContent = 'Login to your ProGear account';
      if (pageTitle) pageTitle.textContent = 'Login to ProGear';
      if (pageSubtitle) pageSubtitle.textContent = 'Access your account and explore premium sports gear';
    } else {
      loginForm.classList.add('hidden');
      registerForm.classList.remove('hidden');
      if (authTitle) authTitle.textContent = 'Join ProGear';
      if (authSubtitle) authSubtitle.textContent = 'Create your account today';
      if (pageTitle) pageTitle.textContent = 'Join ProGear';
      if (pageSubtitle) pageSubtitle.textContent = 'Register now and start shopping';
    }


    const newToggleLink = document.getElementById('toggleLink');
    if (newToggleLink) {
      newToggleLink.removeEventListener('click', handleToggle);
      newToggleLink.addEventListener('click', handleToggle);
    }
  }

  toggleLink.addEventListener('click', handleToggle);
}

const style = document.createElement('style');
style.textContent = `
  @keyframes slideIn {
    from {
      transform: translateX(400px);
      opacity: 0;
    }
    to {
      transform: translateX(0);
      opacity: 1;
    }
  }
  
  @keyframes slideOut {
    from {
      transform: translateX(0);
      opacity: 1;
    }
    to {
      transform: translateX(400px);
      opacity: 0;
    }
  }
`;
document.head.appendChild(style);