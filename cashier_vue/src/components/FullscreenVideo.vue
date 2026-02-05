<template>
  <div class="video-container" v-if="videoUrl">
    <video
        ref="videoRef"
        :src="videoUrl"
        controls
        autoplay
        @loadedmetadata="enterFullscreen"
    ></video>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const videoRef = ref(null)
const videoUrl = ref('')

const fetchVideo = async () => {
  try {
    const response = await fetch('https://*****.ru/api/cashier-bg.php')
    const data = await response.json()
    videoUrl.value = data.video
  } catch (err) {
    console.error('Ошибка при загрузке видео:', err)
  }
}

const enterFullscreen = () => {
  const video = videoRef.value
  if (video && video.requestFullscreen) {
    video.requestFullscreen().catch(err => {
      console.warn('Не удалось открыть видео в полноэкранном режиме:', err)
    })
  }
}

onMounted(() => {
  fetchVideo()
})
</script>

<style scoped>
.video-container {
  width: 100%;
  height: 100%;
}
video {
  width: 100%;
  height: auto;
}
</style>
