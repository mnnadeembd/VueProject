<script setup>
import { ref, onMounted, watch } from 'vue'
import Chart from 'chart.js/auto'

/* =====================
  Report Type
===================== */
const reportType = ref('monthly')

/* =====================
  Stats Data
===================== */
const stats = {
  monthly: [
    { title: 'Total Earnings', value: '$12,450', icon: '💰', bg: 'bg-earning' },
    { title: 'Total Sales', value: '1,245', icon: '🛒', bg: 'bg-sales' },
    { title: 'Total Returns', value: '45', icon: '↩️', bg: 'bg-returns' },
    { title: 'Net Profit', value: '$7,820', icon: '📈', bg: 'bg-profit' },
  ],
  yearly: [
    { title: 'Total Earnings', value: '$148,300', icon: '💰', bg: 'bg-earning' },
    { title: 'Total Sales', value: '14,860', icon: '🛒', bg: 'bg-sales' },
    { title: 'Total Returns', value: '540', icon: '↩️', bg: 'bg-returns' },
    { title: 'Net Profit', value: '$92,200', icon: '📈', bg: 'bg-profit' },
  ],
}

/* =====================
  Chart Data
===================== */
const salesData = {
  monthly: [120, 190, 300, 250, 220, 310],
  yearly: [1200, 1900, 3000, 2500, 2200, 3100, 4000, 3800, 4200, 4600, 4800, 5200],
}

const earningsData = {
  monthly: [45, 30, 15],
  yearly: [50, 35, 15],
}

let salesChart = null
let earningsChart = null

/* =====================
  Render Charts
===================== */
const renderCharts = () => {
  if (salesChart) salesChart.destroy()
  if (earningsChart) earningsChart.destroy()

  // Sales Line Chart
  salesChart = new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
      labels:
        reportType.value === 'monthly'
          ? ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6']
          : ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
      datasets: [
        {
          label: 'Sales',
          data: salesData[reportType.value],
          borderWidth: 2,
          tension: 0.4,
        },
      ],
    },
  })

  // Earnings Pie Chart
  earningsChart = new Chart(document.getElementById('earningsChart'), {
    type: 'pie',
    data: {
      labels: ['Profit', 'Expenses', 'Returns'],
      datasets: [
        {
          data: earningsData[reportType.value],
        },
      ],
    },
  })
}

onMounted(renderCharts)
watch(reportType, renderCharts)
</script>

<template>
  <div class="dashboard">

    <!-- Header -->
    <div class="dashboard-header">
      <div>
        <h3>Dashboard Overview</h3>
        <p>Business insights based on selected report</p>
      </div>

      <select v-model="reportType" class="report-select">
        <option value="monthly">Monthly</option>
        <option value="yearly">Yearly</option>
      </select>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
      <div
        v-for="(item, index) in stats[reportType]"
        :key="index"
        class="stat-card"
        :class="item.bg"
      >
        <div class="stat-icon">{{ item.icon }}</div>
        <div>
          <h6>{{ item.title }}</h6>
          <h4>{{ item.value }}</h4>
        </div>
      </div>
    </div>

    <!-- Charts -->
    <div class="chart-grid">
      <div class="chart-card">
        <h5>Sales Trend</h5>
        <canvas id="salesChart"></canvas>
      </div>

      <div class="chart-card">
        <h5>Earnings Breakdown</h5>
        <canvas id="earningsChart"></canvas>
      </div>
    </div>

    <!-- Bottom Sections -->
    <div class="dashboard-sections">
      <div class="section-card">
        <h5>{{ reportType === 'yearly' ? 'Yearly' : 'Monthly' }} Sales Summary</h5>
        <p>
          {{ reportType === 'yearly'
            ? 'Sales grew steadily throughout the year.'
            : 'Sales increased by 12% this month.' }}
        </p>
      </div>

      <div class="section-card">
        <h5>Recent Activity</h5>
        <ul class="activity-list">
          <li>✔ Order #1024 completed</li>
          <li>✔ Payment received</li>
          <li>↩ Order #1018 returned</li>
        </ul>
      </div>
    </div>

  </div>
</template>

<style scoped>
.dashboard {
  padding: 20px;
}

/* Header */
.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.dashboard-header p {
  color: #666;
  font-size: 14px;
}

.report-select {
  padding: 6px 10px;
  border-radius: 6px;
  border: 1px solid #ddd;
}

/* Stats */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 15px;
  margin-top: 20px;
}

.stat-card {
  display: flex;
  align-items: center;
  padding: 15px;
  border-radius: 12px;
  color: #fff;
}

.stat-icon {
  font-size: 30px;
  margin-right: 15px;
}

/* Colors */
.bg-earning { background: linear-gradient(135deg, #28a745, #5ddf88); }
.bg-sales   { background: linear-gradient(135deg, #007bff, #5aa7ff); }
.bg-returns { background: linear-gradient(135deg, #dc3545, #ff6b6b); }
.bg-profit  { background: linear-gradient(135deg, #ffc107, #ffda6a); }

/* Charts */
.chart-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 20px;
  margin-top: 25px;
}

.chart-card {
  background: #fff;
  padding: 15px;
  border-radius: 12px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

/* Bottom Sections */
.dashboard-sections {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 15px;
  margin-top: 25px;
}

.section-card {
  background: #fff;
  border-radius: 10px;
  padding: 15px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
</style>
