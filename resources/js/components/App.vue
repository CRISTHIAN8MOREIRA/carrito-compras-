<template>
  <div class="p-6 bg-gray-100 min-h-screen">
    <h1 class="text-3xl font-bold mb-6 text-center">
      🛒 Carrito tipo Treinta
    </h1>

    <!-- PRODUCTOS -->
    <h2 class="text-xl font-semibold mb-4">Productos</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div
        v-for="product in products"
        :key="product.id"
        class="bg-white p-4 rounded-xl shadow-md hover:shadow-lg transition"
      >
        <img
          :src="product.image"
          @error="onImageError"
          class="w-full h-40 object-cover rounded-lg mb-3"
        />

        <h3 class="font-bold text-lg">{{ product.name }}</h3>
        <p class="text-gray-600">${{ product.price }}</p>

        <button
          @click="addToCart(product)"
          class="mt-3 w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition"
        >
          🛒 Agregar
        </button>
      </div>
    </div>

    <!-- CARRITO -->
    <h2 class="text-xl font-semibold mt-8 mb-4">Carrito</h2>

    <div class="bg-white p-4 rounded-xl shadow-md">
      <div v-if="cart.length">
        <div
          v-for="item in cart"
          :key="item.id"
          class="flex justify-between items-center border-b py-2"
        >
          <div>
            <p class="font-bold">{{ item.name }}</p>
            <p class="text-sm text-gray-500">
              ${{ item.price }} x {{ item.quantity }}
            </p>
          </div>

          <!-- SUBTOTAL CORREGIDO -->
          <p class="font-bold">
            ${{ Number(item.price) * Number(item.quantity) }}
          </p>
        </div>
      </div>

      <p v-else class="text-gray-500">Carrito vacío</p>

      <!-- TOTAL CORREGIDO -->
      <h3 class="text-xl font-bold mt-4">
        Total: ${{ total }}
      </h3>

      <button
        v-if="cart.length"
        @click="checkout"
        class="mt-4 w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition"
      >
        Finalizar compra
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'

const products = ref([])
const cart = ref([])

// Cargar productos correctamente
onMounted(async () => {
  try {
    const res = await fetch('/products')
    const data = await res.json()

    //  Soporta ambos formatos: {data: []} o []
    products.value = data.data || data

  } catch (error) {
    console.error('Error cargando productos:', error)
  }
})

// Agregar al carrito (con conversión segura)
function addToCart(product) {
  const existing = cart.value.find(p => p.id === product.id)

  if (existing) {
    existing.quantity++
  } else {
    cart.value.push({
      ...product,
      price: Number(product.price), //  clave
      quantity: 1
    })
  }
}

//  Total SIN NaN
const total = computed(() => {
  return cart.value.reduce((sum, item) => {
    return sum + (Number(item.price) * Number(item.quantity))
  }, 0)
})

//  Fallback de imagen
function onImageError(event) {
  event.target.src = 'https://via.placeholder.com/300x200'
}

// Finalizar compra
async function checkout() {
  try {
    await fetch('/sales', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        cart: cart.value,
        total: total.value
      })
    })

    alert('Venta realizada ✅')
    cart.value = []

  } catch (error) {
    console.error(error)
    alert('Error al procesar la venta')
  }
}
</script>