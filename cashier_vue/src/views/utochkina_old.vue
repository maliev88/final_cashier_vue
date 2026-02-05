<template>
  <div class="vue-page-views">
    <!-- Основной контент кассы -->
    <CashierPage
        v-if="!showVideo && !showImages"
        :status="check.Status"
        :items="check.ITEMS"
        :total="check.TOTAL"
        :qrPay="check.QRPay"
    />

    <!-- Видео на весь экран -->
    <video
        v-if="showVideo"
        ref="bgVideo"
        :src="videoUrl"
        class="fullscreen-media"
        autoplay
        muted
        playsinline
        @click="enterFullScreen"
    ></video>

    <!-- Слайдшоу -->
    <div v-if="showImages" class="fullscreen-media">
      <img :src="images[currentImageIndex]" class="fullscreen-media" />
    </div>
  </div>
</template>

<script>
import CashierPage from '@/components/CashierPage.vue'

export default {
  components: { CashierPage },
  data() {
    return {
      check: {},
      previousCheckJSON: '',
      unchangedSince: null,
      mediaLoopActive: false,

      showVideo: false,
      videoUrl: '',

      showImages: false,
      images: [],
      currentImageIndex: 0,
      imageTimer: null,
    };
  },
  mounted() {
    this.fetchCheck(); // Первый запрос
    this.interval = setInterval(this.fetchCheck, 5000); // Каждые 5 сек
  },
  beforeUnmount() {
    clearInterval(this.interval);
    this.stopImageLoop();
  },
  methods: {
    fetchCheck() {
      fetch('https://******.ru/api/cashier-check.php?shop=utochkina')
          .then(res => res.json())
          .then(data => {
            const currentJSON = JSON.stringify(data);
            if (currentJSON === this.previousCheckJSON) {
              if (!this.unchangedSince) {
                this.unchangedSince = Date.now();
              } else {
                const elapsed = Date.now() - this.unchangedSince;
                if (elapsed >= 2 * 60 * 1000 && !this.mediaLoopActive) {
                  this.mediaLoopActive = true;
                  this.fetchMedia();
                }
              }
            } else {
              this.previousCheckJSON = currentJSON;
              this.unchangedSince = null;
              this.mediaLoopActive = false;

              // Сброс показа медиа
              this.stopImageLoop();
              this.showImages = false;
              this.showVideo = false;

              this.check = data;
            }
          })
          .catch(err => console.error('Ошибка при запросе:', err));
    },

    fetchMedia() {
      fetch('https://*******.ru/api/cashier-bg.php?shop=utochkina')
          .then(res => res.json())
          .then(media => {
            if (media.video) {
              this.videoUrl = media.video;
            }
            if (Array.isArray(media.images)) {
              this.images = media.images;
            }
            this.startMediaLoop();
          })
          .catch(err => console.error('Ошибка получения медиа:', err));
    },

    startMediaLoop() {
      this.showVideo = true;
      this.showImages = false;

      this.$nextTick(() => {
        const video = this.$refs.bgVideo;
        if (video) {
          video.play().catch(console.error);
          video.onended = () => {
            this.showVideo = false;
            this.startImageLoop();
          };
        }
      });
    },

    startImageLoop() {
      if (!this.images.length) {
        this.mediaLoopActive = false;
        return;
      }

      this.showImages = true;
      this.currentImageIndex = 0;

      this.stopImageLoop(); // очищаем, если уже был запущен

      this.imageTimer = setInterval(() => {
        this.currentImageIndex++;

        if (this.currentImageIndex >= this.images.length) {
          this.stopImageLoop();
          this.showImages = false;

          // 🔁 Повторно запускаем видео
          setTimeout(() => {
            this.startMediaLoop();
          }, 500); // маленькая пауза перед видео
        }
      }, 3000); // ⏱ 3 секунды задержка между слайдами
    },

    stopImageLoop() {
      if (this.imageTimer) {
        clearInterval(this.imageTimer)
        this.imageTimer = null
      }
    },

    enterFullScreen() {
      const video = this.$refs.bgVideo;
      if (video.requestFullscreen) {
        video.requestFullscreen();
      } else if (video.webkitRequestFullscreen) {
        video.webkitRequestFullscreen();
      } else if (video.mozRequestFullScreen) {
        video.mozRequestFullScreen();
      } else if (video.msRequestFullscreen) {
        video.msRequestFullscreen();
      }
    }
  }
};
</script>

<style scoped>
.fullscreen-media {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  object-fit: cover;
  z-index: 9999;
}
</style>
