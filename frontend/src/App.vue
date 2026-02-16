<template>
  <div class="wrap">
    <h1>ZOO Shipping Calculator</h1>

    <form class="card" @submit.prevent="calculate">
      <label class="field">
        <span>Parcel weight (kg)</span>
        <input
            v-model="weightKg"
            type="number"
            inputmode="decimal"
            step="0.1"
            min="0.1"
            placeholder="e.g. 9.5"
            required
        />
      </label>

      <label class="field">
        <span>Carrier</span>
        <select v-model="carrier" :disabled="carriers.length === 0 || loadingCarriers" required>
          <option v-for="c in carriers" :key="c" :value="c">{{ c }}</option>
        </select>
      </label>

      <button type="submit" :disabled="loading">
        {{ loading ? "Calculating..." : "Calculate price" }}
      </button>
    </form>

    <div v-if="result" class="out ok">
      <div><b>Amount:</b> {{ result.amount }} {{ result.currency }}</div>
      <div><b>Carrier:</b> {{ result.carrier }}</div>
      <div><b>Weight:</b> {{ result.weightKg }} kg</div>
    </div>

    <div v-if="error" class="out err">
      <div class="err-title">Error</div>
      <pre class="err-body">{{ error }}</pre>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";

const carriers = ref([]);
const carrier = ref("");
const weightKg = ref("9.5");

const loading = ref(false);
const loadingCarriers = ref(false);
const result = ref(null);
const error = ref("");

async function loadCarriers() {
  loadingCarriers.value = true;
  error.value = "";
  try {
    const resp = await fetch("/api/v1/shipping/carriers");
    const data = await resp.json().catch(() => null);

    if (!resp.ok) {
      error.value = JSON.stringify(data ?? { error: "Failed to load carriers" }, null, 2);
      return;
    }

    carriers.value = Array.isArray(data?.carriers) ? data.carriers : [];
    carrier.value = carriers.value[0] ?? "";
  } catch (e) {
    error.value = String(e?.message || e);
  } finally {
    loadingCarriers.value = false;
  }
}

function normalizeWeight(value) {
  const n = Number(value);
  return Number.isFinite(n) ? n : NaN;
}

async function calculate() {
  error.value = "";
  result.value = null;

  const w = normalizeWeight(weightKg.value);
  if (!Number.isFinite(w) || w <= 0) {
    error.value = "weightKg must be a positive number";
    return;
  }
  if (!carrier.value) {
    error.value = "carrier is required";
    return;
  }

  loading.value = true;
  try {
    const resp = await fetch("/api/v1/shipping/price", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ carrier: carrier.value, weightKg: w }),
    });

    const data = await resp.json().catch(() => null);
    if (!resp.ok) {
      const validationText = formatValidationErrors(data);
      if (validationText) {
        error.value = validationText;
        return;
      }

      error.value = data?.error?.message
          ? data.error.message
          : (data ? JSON.stringify(data, null, 2) : `HTTP ${resp.status}`);

      return;
    }

    result.value = data;
  } catch (e) {
    error.value = String(e?.message || e);
  } finally {
    loading.value = false;
  }
}
function formatValidationErrors(payload) {
  const errors = payload?.errors;
  if (!errors || typeof errors !== "object") return "";

  const lines = [];
  for (const [field, messages] of Object.entries(errors)) {
    if (Array.isArray(messages)) {
      for (const m of messages) lines.push(`${field}: ${m}`);
    } else if (typeof messages === "string") {
      lines.push(`${field}: ${messages}`);
    }
  }
  return lines.join("\n");
}

onMounted(loadCarriers);
</script>


<style>
:root {
  font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial;
  line-height: 1.4;
  color: #111;
}
.wrap {
  max-width: 520px;
  margin: 40px auto;
  padding: 0 16px;
}
h1 {
  font-size: 22px;
  margin: 0 0 16px;
}
.card {
  border: 1px solid #e6e6e6;
  border-radius: 10px;
  padding: 16px;
  display: grid;
  gap: 12px;
}
.field {
  display: grid;
  gap: 6px;
}
.field > span {
  font-size: 13px;
  color: #444;
}
input, select, button {
  border-radius: 8px;
  border: 1px solid #ddd;
  padding: 10px 12px;
  font-size: 14px;
}
button {
  cursor: pointer;
  border: 1px solid #111;
  background: #111;
  color: white;
}
button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
.out {
  margin-top: 14px;
  border-radius: 10px;
  padding: 12px 14px;
  border: 1px solid;
}
.ok {
  border-color: #b7e3c0;
  background: #f3fff5;
  color: black;
}
.err {
  border-color: #f2b8b8;
  background: #fff5f5;
}
.err-title {
  font-weight: 600;
  margin-bottom: 6px;
  color: red;
}
.err-body {
  margin: 0;
  white-space: pre-wrap;
  word-break: break-word;
  color: red;
}
.hint {
  margin-top: 14px;
  color: #666;
  font-size: 13px;
}
code {
  background: #f6f6f6;
  padding: 2px 6px;
  border-radius: 6px;
}
</style>
