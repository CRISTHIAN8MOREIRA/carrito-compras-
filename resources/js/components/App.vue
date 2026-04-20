<template>
  <div>
    <h1>Carrito tipo Treinta</h1>

    <h2>Productos</h2>

    <ul v-if="products.length">
      <li v-for="product in products" :key="product.id">
        {{ product.name }} - ${{ product.price }}

        <button @click="addToCart(product)">
          Agregar
        </button>
      </li>
    </ul>

    <p v-else>No hay productos</p>

    <h2>Carrito</h2>

    <ul v-if="cart.length">
      <li v-for="item in cart" :key="item.id">
        {{ item.name }} - ${{ item.price }} x {{ item.quantity }}
      </li>
    </ul>

    <p v-else>Carrito vacío</p>

    <h3>Total: ${{ total }}</h3>

    <button v-if="cart.length" @click="checkout">
      Finalizar compra
    </button>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'

const products = ref([])
const cart = ref([])

// Cargar productos
onMounted(async () => {
  try {
    const res = await fetch('/products', {
      headers: {
        'Accept': 'application/json'
      }
    })

    const data = await res.json()
    products.value = data.data
  } catch (error) {
    console.error('Error al cargar productos:', error)
  }
})

// Agregar al carrito
function addToCart(product) {
  const existing = cart.value.find(p => p.id === product.id)

  if (existing) {
    existing.quantity++
  } else {
    cart.value.push({
      ...product,
      quantity: 1
    })
  }
}

// Total dinámico
const total = computed(() => {
  return cart.value.reduce((sum, item) => {
    return sum + (item.price * item.quantity)
  }, 0)
})

// FINALIZAR COMPRA (CORREGIDO)
async function checkout() {
  try {
    const res = await fetch('/sales', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json', // ✅ CLAVE (evita HTML de Laravel)
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      },
      body: JSON.stringify({
        cart: cart.value,
        total: total.value
      })
    })

    const data = await res.json()

    if (!res.ok) {
      throw new Error(data.message || data.error || 'Error al procesar la venta')
    }

    alert('Venta realizada correctamente ✅')

    cart.value = []

  } catch (error) {
    console.error('ERROR:', error)
    alert('Error: ' + error.message)
  }
}
</script>