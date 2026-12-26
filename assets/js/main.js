const prices = {
  "Horog-horog": 12000, "Bongko Mento": 10000, "Singit": 20000,
  "Sop Udang": 25000, "Kuluban": 8000, "Lontong Krubyuk": 15000,
  "Gempol Pleret": 7000, "Adon Adon Coro": 7000, "Es Rumput Laut": 8000,
  "Kopi Tempur": 6000, "Wedang Blung": 9000, "Serta Kicak": 5000,
  "Rondho Royal": 6000, "Turuk Bintul": 7000, "Bontosan": 5000,
  "Moto Belong": 6000, "Carang Madu": 4000
};

const formatRupiah = value => new Intl.NumberFormat("id-ID", {
  style: "currency", currency: "IDR", maximumFractionDigits: 0
}).format(value);

function calculateTotal() {
  let total = 0;
  document.querySelectorAll(".menu-item").forEach(item => {
    const menu = item.querySelector("select")?.value;
    const quantity = Math.max(1, Number(item.querySelector(".jumlah")?.value) || 1);
    total += (prices[menu] || 0) * quantity;
  });

  const totalOutput = document.getElementById("totalHarga");
  if (!totalOutput) return;

  const value = formatRupiah(total);
  if ("value" in totalOutput) totalOutput.value = value;
  else totalOutput.textContent = value;
}

function wireMenuItem(item) {
  item.querySelectorAll("select, input").forEach(control => {
    control.addEventListener("change", calculateTotal);
    control.addEventListener("input", calculateTotal);
  });

  item.querySelector(".hapus")?.addEventListener("click", () => {
    const items = document.querySelectorAll(".menu-item");
    if (items.length > 1) item.remove();
    calculateTotal();
  });
}

document.querySelectorAll(".menu-item").forEach(wireMenuItem);

document.getElementById("tambahMenu")?.addEventListener("click", () => {
  const wrapper = document.getElementById("menu-wrapper");
  const template = wrapper?.querySelector(".menu-item");
  if (!template) return;

  const copy = template.cloneNode(true);
  copy.querySelector("select").selectedIndex = 0;
  copy.querySelector(".jumlah").value = 1;
  wrapper.insertBefore(copy, document.getElementById("tambahMenu"));
  wireMenuItem(copy);
  calculateTotal();
});

calculateTotal();
