<template>
  <div class="vue-page-views">
    <!-- Основной контент кассы -->
    <CashierPage
        v-if="!showMedia"
        :status="check.Status"
        :items="check.ITEMS"
        :total="check.TOTAL"
        :qrPay="check.QRPay"
    />

    <!-- Медиа отображение с анимацией -->
    <!--transition name="fade" mode="out-in"-->
      <div v-if="showMedia" :key="currentMedia" class="fullscreen-media">
        <!-- заменили v-if на v-show -->
        <video
            v-show="isCurrentVideo"
            ref="bgVideo"
            :src="currentMedia"
            class="fullscreen-media"
            autoplay
            muted
            playsinline
        ></video>
        <img
            v-show="!isCurrentVideo"
            :src="currentMedia"
            class="fullscreen-media"
            alt="media"
        />
      </div>
    <!--/transition-->
  </div>
</template>


<script>
import CashierPage from '@/components/CashierPage.vue';

export default {
  components: {CashierPage},
  data() {
    return {
      check: {},
      previousCheckJSON: '',
      unchangedSince: null,
      mediaLoopActive: false,

      mediaList: [],
      currentMediaIndex: 0,
      currentMedia: '',
      isCurrentVideo: false,
      showMedia: false,
      mediaTimer: null,
      imagesTimeout: 5000,
      showSliderTimeout: 20000,
    };
  },
  mounted() {
    this.fetchCheck();
    this.interval = setInterval(this.fetchCheck, 5000);
  },
  beforeUnmount() {
    clearInterval(this.interval);
    this.stopMediaLoop();
  },
  methods: {
    fetchCheck() {
      fetch(this.$apiDomain+ '/api/cashier-check.php?shop=utochkina')
          .then(res => res.json())
          .then(data => {
            const currentJSON = JSON.stringify(data);
            const status = data?.Status;
            const isSuccessOrNill = status === 'Successful' || status === 'Nill';
            const itemsIsEmpty = !data?.ITEMS || data.ITEMS.length === 0;
            const showSliderTimeoutVal = data.SHOW_SLIDER_TIMEOUT || this.showSliderTimeout;

            if (currentJSON === this.previousCheckJSON) {
              if (!this.unchangedSince) {
                this.unchangedSince = Date.now();
              } else {
                const elapsed = Date.now() - this.unchangedSince;
                // Если status === 'Successful' или 'Nill', то медиа запускается немедленно, т.е слайдер может запуститься сразу, игнорируя таймер
                /*(elapsed >= showSliderTimeoutVal && itemsIsEmpty && !this.mediaLoopActive && !isSuccessOrNill) ||
                      (isSuccessOrNill && !this.mediaLoopActive)*/

                if (
                    elapsed >= showSliderTimeoutVal
                    && (isSuccessOrNill || itemsIsEmpty)
                    && !this.mediaLoopActive
                ) {
                  this.mediaLoopActive = true;
                  this.fetchMedia();
                }
              }
            } else {
              this.previousCheckJSON = currentJSON;
              this.unchangedSince = null;
              this.mediaLoopActive = false;
              this.stopMediaLoop();
              this.showMedia = false;
              this.mediaList = [];
              this.check = data;
            }
          })
          .catch(err => console.error('Ошибка при запросе:', err));
    },

    fetchMedia() {
      fetch(this.$apiDomain+'/api/cashier-bg.php?shop=utochkina')
          .then(res => res.json())
          .then(media => {
            if (!media || !Array.isArray(media.media_list)) return;

            this.mediaList = media.media_list;
            this.imagesTimeout = media.images_timeout || 5000;
            this.currentMediaIndex = 0;
            this.startMediaLoop();
          })
          .catch(err => console.error('Ошибка получения медиа:', err));
    },

    startMediaLoop() {
      if (!this.mediaList.length) return;

      // Очистим таймер и остановим предыдущее видео
      this.stopMediaLoop();

      // Показать медиа-блок
      this.showMedia = true;

      // Установить текущий медиа-файл
      const item = this.mediaList[this.currentMediaIndex];
      this.currentMedia = item;
      this.isCurrentVideo = this.isVideo(item);

      // Обработка видео
      if (this.isCurrentVideo) {
        // Подождать чуть дольше, чем nextTick, чтобы DOM полностью обновился
        setTimeout(() => {
          const video = this.$refs.bgVideo;
          if (video) {
            video.currentTime = 0;
            video.play().catch(err => {
              console.error('Ошибка воспроизведения видео:', err);
              this.nextMedia(); // не зависаем, если ошибка
            });
            video.onended = () => this.nextMedia();
          } else {
            console.warn('Видео элемент не найден — переход к следующему медиа');
            this.nextMedia();
          }
        }, 150); // небольшая задержка даёт DOM время отрендериться
      } else {
        // Картинка — просто таймер
        this.mediaTimer = setTimeout(() => {
          this.nextMedia();
        }, this.imagesTimeout);
      }
    },

    nextMedia() {
      this.currentMediaIndex++;
      if (this.currentMediaIndex >= this.mediaList.length) {
        this.currentMediaIndex = 0;
      }
      this.startMediaLoop();
    },

    stopMediaLoop() {
      clearTimeout(this.mediaTimer);
      this.mediaTimer = null;

      const video = this.$refs.bgVideo;
      if (video) {
        video.pause();
        video.onended = null;
        video.currentTime = 0;
      }
    },

    isVideo(url) {
      return url.match(/\.(mp4|webm|ogg)$/i);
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

/* Fade transition */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.8s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>