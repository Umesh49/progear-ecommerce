function addToCart(id, name, price) {
  const cart = JSON.parse(localStorage.getItem("cart")) || []
  const existingItem = cart.find((item) => item.id === id)

  if (existingItem) {
    existingItem.quantity += 1
  } else {
    cart.push({ id, name, price, quantity: 1 })
  }

  localStorage.setItem("cart", JSON.stringify(cart))
  updateCartCount()
  showNotification(`${name} added to cart!`)
}

function updateCartCount() {
  const cart = JSON.parse(localStorage.getItem("cart")) || []
  const count = cart.reduce((sum, item) => sum + item.quantity, 0)
  const cartCountElements = document.querySelectorAll("#cartCount")
  cartCountElements.forEach((el) => (el.textContent = count))
}

function changeImage(thumbnail) {
  const mainImage = document.getElementById("mainImage")
  if (mainImage) {
    mainImage.src = thumbnail.src
  }
}

function displayCart() {
  const cart = JSON.parse(localStorage.getItem('cart')) || []
  const emptyCart = document.getElementById('emptyCart')
  const cartContent = document.getElementById('cartContent')
  const cartItems = document.getElementById('cartItems')

  if (!cartItems) return

  if (cart.length === 0) {
    if (emptyCart) emptyCart.classList.remove('hidden')
    if (cartContent) cartContent.classList.add('hidden')
  } else {
    if (emptyCart) emptyCart.classList.add('hidden')
    if (cartContent) cartContent.classList.remove('hidden')
    cartItems.innerHTML = ''
    const itemCount = document.getElementById('itemCount')
    if (itemCount) itemCount.textContent = `${cart.length} item${cart.length !== 1 ? 's' : ''}`

    cart.forEach((item, index) => {
      const total = (item.price * item.quantity).toFixed(2)
      const row = document.createElement('tr')
      row.innerHTML = `
        <td class="product-name">${item.name}</td>
        <td>€${item.price.toFixed(2)}</td>
        <td>
          <div class="quantity-control">
            <button onclick="decreaseQty(${index})">−</button>
            <input type="number" min="1" value="${item.quantity}" onchange="updateQuantity(${index}, this.value)">
            <button onclick="increaseQty(${index})">+</button>
          </div>
        </td>
        <td class="item-total">€${total}</td>
        <td><button class="btn btn-small btn-danger" onclick="removeFromCart(${index})">Remove</button></td>
      `
      cartItems.appendChild(row)
    })

    updateCartSummary()
  }
}

function increaseQty(index) {
  const cart = JSON.parse(localStorage.getItem('cart')) || []
  cart[index].quantity++
  localStorage.setItem('cart', JSON.stringify(cart))
  displayCart()
}

function decreaseQty(index) {
  const cart = JSON.parse(localStorage.getItem('cart')) || []
  if (cart[index].quantity > 1) {
    cart[index].quantity--
    localStorage.setItem('cart', JSON.stringify(cart))
    displayCart()
  }
}

function updateQuantity(index, quantity) {
  const cart = JSON.parse(localStorage.getItem('cart')) || []
  const qty = parseInt(quantity)
  if (qty > 0) {
    cart[index].quantity = qty
    localStorage.setItem('cart', JSON.stringify(cart))
    displayCart()
  }
}

function removeFromCart(index) {
  const cart = JSON.parse(localStorage.getItem('cart')) || []
  cart.splice(index, 1)
  localStorage.setItem('cart', JSON.stringify(cart))
  updateCartCount()
  displayCart()
}

function updateCartSummary() {
  const cart = JSON.parse(localStorage.getItem('cart')) || []
  const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0)
  const shipping = subtotal > 100 ? 0 : 10
  const tax = subtotal * 0.08
  const total = subtotal + shipping + tax

  const subtotalEl = document.getElementById('subtotal')
  const shippingEl = document.getElementById('shipping')
  const taxEl = document.getElementById('tax')
  const totalEl = document.getElementById('total')

  if (subtotalEl) subtotalEl.textContent = `€${subtotal.toFixed(2)}`
  if (shippingEl) shippingEl.textContent = `€${shipping.toFixed(2)}`
  if (taxEl) taxEl.textContent = `€${tax.toFixed(2)}`
  if (totalEl) totalEl.textContent = `€${total.toFixed(2)}`
}

function proceedToCheckout() {
  const cart = JSON.parse(localStorage.getItem('cart')) || []
  if (cart.length > 0) {
    window.location.href = 'checkout.html'
  } else {
    showNotification('Your cart is empty!')
  }
}

function applyPromo() {
  const promoInput = document.getElementById('promoCode')
  if (promoInput) {
    const code = promoInput.value
    if (code.trim()) {
      showNotification(`Promo code "${code}" applied!`)
    } else {
      showNotification('Please enter a promo code')
    }
  }
}

const menuToggle = document.getElementById("menuToggle")
const navMenu = document.getElementById("navMenu")

if (menuToggle && navMenu) {
  menuToggle.addEventListener("click", () => {
    navMenu.classList.toggle("active")
  })

  document.querySelectorAll(".nav-link").forEach((link) => {
    link.addEventListener("click", () => {
      navMenu.classList.remove("active")
    })
  })
}

document.addEventListener("click", (e) => {
  if (navMenu && menuToggle && !navMenu.contains(e.target) && !menuToggle.contains(e.target)) {
    navMenu.classList.remove("active")
  }
})

function showNotification(message) {
  const notification = document.createElement("div")
  notification.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #2ecc71;
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 0.5rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    z-index: 10000;
    animation: slideIn 0.3s ease;
  `
  notification.textContent = message
  document.body.appendChild(notification)

  setTimeout(() => {
    notification.style.animation = "slideOut 0.3s ease"
    setTimeout(() => notification.remove(), 300)
  }, 3000)
}


const style = document.createElement("style")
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
`
document.head.appendChild(style)

const newsletterForm = document.getElementById("newsletterForm")
if (newsletterForm) {
  newsletterForm.addEventListener("submit", (e) => {
    e.preventDefault()
    showNotification("Thank you for subscribing!")
    newsletterForm.reset()
  })
}

const contactForm = document.getElementById('contactForm')
if (contactForm) {
  contactForm.addEventListener('submit', (e) => {
    e.preventDefault()
    showNotification('Thank you for your message! We will get back to you soon.')
    contactForm.reset()
  })
}

function displayOrderSummary() {
  const cart = JSON.parse(localStorage.getItem('cart')) || []
  const summaryItems = document.getElementById('summaryItems')

  if (!summaryItems) return

  summaryItems.innerHTML = ''

  let subtotal = 0
  cart.forEach(item => {
    const itemTotal = item.price * item.quantity
    subtotal += itemTotal
    const div = document.createElement('div')
    div.className = 'summary-item-detail'
    div.innerHTML = `
      <span>${item.name} x${item.quantity}</span>
      <span>€${itemTotal.toFixed(2)}</span>
    `
    summaryItems.appendChild(div)
  })

  const shipping = 10
  const tax = subtotal * 0.08
  const total = subtotal + shipping + tax

  const summarySubtotal = document.getElementById('summarySubtotal')
  const summaryTax = document.getElementById('summaryTax')
  const summaryTotal = document.getElementById('summaryTotal')

  if (summarySubtotal) summarySubtotal.textContent = `€${subtotal.toFixed(2)}`
  if (summaryTax) summaryTax.textContent = `€${tax.toFixed(2)}`
  if (summaryTotal) summaryTotal.textContent = `€${total.toFixed(2)}`
}

const checkoutForm = document.getElementById('checkoutForm')
if (checkoutForm) {
  checkoutForm.addEventListener('submit', (e) => {
    e.preventDefault()
    showNotification('Order placed successfully!')
    localStorage.removeItem('cart')
    setTimeout(() => {
      window.location.href = 'products.html'
    }, 1500)
  })
}

const toggleLink = document.getElementById('toggleLink')
const loginForm = document.getElementById('loginForm')
const registerForm = document.getElementById('registerForm')

if (toggleLink && loginForm && registerForm) {
  const authTitle = document.getElementById('authTitle')
  const authSubtitle = document.getElementById('authSubtitle')
  const pageTitle = document.getElementById('pageTitle')
  const pageSubtitle = document.getElementById('pageSubtitle')
  let isLogin = true

  function setupToggleLink() {
    const link = document.getElementById('toggleLink')
    if (link) {
      link.addEventListener('click', (e) => {
        e.preventDefault()
        isLogin = !isLogin

        if (isLogin) {
          loginForm.classList.remove('hidden')
          registerForm.classList.add('hidden')
          if (authTitle) authTitle.textContent = 'Welcome Back'
          if (authSubtitle) authSubtitle.textContent = 'Login to your ProGear account'
          if (pageTitle) pageTitle.textContent = 'Login to ProGear'
          if (pageSubtitle) pageSubtitle.textContent = 'Access your account and explore premium sports gear'
        } else {
          loginForm.classList.add('hidden')
          registerForm.classList.remove('hidden')
          if (authTitle) authTitle.textContent = 'Join ProGear'
          if (authSubtitle) authSubtitle.textContent = 'Create your account today'
          if (pageTitle) pageTitle.textContent = 'Join ProGear'
          if (pageSubtitle) pageSubtitle.textContent = 'Register now and start shopping'
        }

        setupToggleLink()
      })
    }
  }

  setupToggleLink()

  loginForm.addEventListener('submit', (e) => {
    e.preventDefault()
    showNotification('Login successful!')
  })

  registerForm.addEventListener('submit', (e) => {
    e.preventDefault()
    showNotification('Registration successful!')
  })
}

const adminLinks = document.querySelectorAll('.admin-link')
const adminSections = document.querySelectorAll('.admin-section')

if (adminLinks.length > 0 && adminSections.length > 0) {
  adminLinks.forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault()
      const target = link.getAttribute('href').substring(1)

      adminSections.forEach(section => section.classList.remove('active'))
      adminLinks.forEach(l => l.classList.remove('active'))

      const targetSection = document.getElementById(target)
      if (targetSection) targetSection.classList.add('active')
      link.classList.add('active')
    })
  })
}

function openAddProductForm() {
  const form = document.getElementById('addProductForm')
  if (form) {
    form.classList.remove('hidden')
    form.scrollIntoView({ behavior: 'smooth' })
  }
}

function closeAddProductForm() {
  const form = document.getElementById('addProductForm')
  if (form) form.classList.add('hidden')
}

const addProductForm = document.getElementById('addProductForm')
if (addProductForm) {
  addProductForm.addEventListener('submit', (e) => {
    e.preventDefault()
    showNotification('Product added successfully!')
    closeAddProductForm()
    addProductForm.reset()
  })
}

const settingsForm = document.querySelector('#settings form')
if (settingsForm) {
  settingsForm.addEventListener('submit', (e) => {
    e.preventDefault()
    showNotification('Settings saved successfully!')
  })
}

function resetSettings() {
  const form = document.querySelector('#settings form')
  if (form) form.reset()
}

function validateEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  return re.test(email)
}

function checkPasswordStrength(password) {
  let strength = 0
  if (password.length >= 8) strength++
  if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++
  if (/[0-9]/.test(password)) strength++
  if (/[^a-zA-Z0-9]/.test(password)) strength++
  return strength
}

updateCartCount()
if (document.getElementById('cartItems')) {
  displayCart()
}
if (document.getElementById('summaryItems')) {
  displayOrderSummary()
}