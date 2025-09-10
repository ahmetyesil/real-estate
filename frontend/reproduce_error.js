// Script to reproduce the Nuxt composable error
// This simulates what happens when the services are imported

console.log('Attempting to reproduce the error...')

try {
  // This will fail because we're not in a Nuxt context
  const propertyService = require('./app/services/propertyService.js')
  console.log('Property service loaded successfully')
} catch (error) {
  console.error('Error reproduced:', error.message)
  console.error('Stack trace:', error.stack)
}