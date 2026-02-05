<template>
  <div class="bl_cashier_page">
    <div class="bl_cashier_page_container">
      <div class="_cashier_page_left">
        <div class="page_container" :class="{ page_success: ['Successful', 'Error'].includes(status) }">
          <template v-if="!['Successful', 'Error'].includes(status)">
            <div class="bl_cashier">
              <div class="b_table_cashier">
                <div class="b_table_cashier_top">
                  <div class="tr_line">
                    <div class="_td_item _td_name">Наименование</div>
                    <div class="_td_item _td_count">Кол.</div>
                    <div class="_td_item _td_price">Цена</div>
                    <div class="_td_item _td_amount">Сумма</div>
                  </div>
                </div>
                <div class="b_table_cashier_bottom">
                  <div class="tr_line" v-for="(item, index) in items" :key="index">
                    <div class="_td_item _td_name">{{ item.Name }}</div>
                    <div class="_td_item _td_count"><div>{{ item.Count }}</div></div>
                    <div class="_td_item _td_price"><div>{{ item.Price }}</div></div>
                    <div class="_td_item _td_amount">
                      <div>{{ item.Amount }}</div>
                      <!--div class="_td_amount_discount" v-if="item.Discount">{{ item.Discount }}</div-->
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </template>
          <div v-else class="_success_text">
            <template v-if="status === 'Successful'">
              Спасибо<br />за покупку!
            </template>
            <template v-if="status === 'Error'">
              Оплата<br />не прошла!
            </template>
          </div>
        </div>

        <div class="page_footer" v-if="!['Successful', 'Error'].includes(status)">
          <div class="_items_total">
            <div class="_total_left">&nbsp;</div>
            <div class="_total_info">
              <div class="_info_item">
                <span class="_info_title">Всего:</span>
                <span class="_info_value">{{ totalAmount }}</span>
              </div>
              <div class="_info_item">
                <span class="_info_title">Скидка:</span>
                <span class="_info_value">{{ totalDiscount }}</span>
              </div>
              <div class="_info_item">
                <span class="_info_title">К оплате:</span>
                <span class="_info_value">{{ totalSum }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="_cashier_page_right">
        <div class="page_container page_success">
          <div v-if="qrPay && !isSuccess" class="bl_qrpay">
            <div class="b_title">Отсканируйте для оплаты</div>
            <div class="b_qr_img">
              <img class="st_qrpay" :src="`data:image/png;base64,${qrPay}`" alt="QRPay" />
            </div>
          </div>
          <div v-else class="site_logo_big"></div>
        </div>

        <div class="page_footer">
          <div class="b_line_info">
            <div class="_list_top">&nbsp;</div>
            <div class="_list_pict">
              <div v-for="n in 7" :key="n" :class="['_it_pict_', `_pict_${n}`]"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  status: String,
  items: Array,
  total: Object,
  qrPay: String
})

const isSuccess = status === 'Successful'
const isStatus = status

const totalAmount = computed(() => props.total?.TotalAmount || 0)
const totalDiscount = computed(() => props.total?.TotalDiscount || 0)
const totalSum = computed(() => props.total?.TotalSum || 0)

</script>
