const dorilar = [
  { nom: "Paracetamol", narx: "5000 so‘m", tavsif: "Isitma va og‘riqqa qarshi vosita." },
  { nom: "Ibuprofen", narx: "7000 so‘m", tavsif: "Yallig‘lanishga qarshi dorilar toifasiga kiradi." },
  { nom: "Aspirin", narx: "6000 so‘m", tavsif: "Qon aylanishni yaxshilovchi dori." },
  { nom: "Nurofen", narx: "8500 so‘m", tavsif: "Og‘riqni kamaytiruvchi va isitmani tushiruvchi." },
  { nom: "Amoxicillin", narx: "9000 so‘m", tavsif: "Antibiotik dori vositasi." },
];

const searchInput = document.getElementById("searchInput");
const results = document.getElementById("results");

function displayResults(list) {
  results.innerHTML = "";
  if(list.length === 0){
    results.innerHTML = "<p>Hech narsa topilmadi 😕</p>";
    return;
  }
  list.forEach(dori => {
    const card = document.createElement("div");
    card.className = "product-card";
    card.innerHTML = `<h3>${dori.nom}</h3>
                      <p>${dori.tavsif}</p>
                      <p class="price">${dori.narx}</p>
                      <button class="buy-btn">Sotib olish</button>`;
    results.appendChild(card);
  });
}

// Qidiruv funksiyasi
searchInput.addEventListener("input", e => {
  const q = e.target.value.toLowerCase();
  const filtr = dorilar.filter(d => d.nom.toLowerCase().includes(q));
  displayResults(filtr);
});

// Boshlang‘ich holatda hamma dorilar chiqsin
displayResults(dorilar);
// JavaScript Document
const dorilar = <?php
  $dorilar = [
    ['id'=>1,'nom'=>'Paracetamol'],
    ['id'=>2,'nom'=>'Ibuprofen'],
    ['id'=>3,'nom'=>'Aspirin'],
    ['id'=>4,'nom'=>'Nurofen'],
    ['id'=>5,'nom'=>'Amoxicillin']
  ];
  echo json_encode($dorilar);
?>;

const searchInput = document.getElementById("searchInput");
const suggestions = document.getElementById("suggestions");

searchInput.addEventListener("input", function() {
  const q = this.value.toLowerCase();
  suggestions.innerHTML = "";
  if(q === "") return;

  const matches = dorilar.filter(d => d.nom.toLowerCase().includes(q));
  matches.forEach(d => {
    const li = document.createElement("li");
    li.textContent = d.nom;
    li.addEventListener("click", () => {
      searchInput.value = d.nom;
      suggestions.innerHTML = "";
    });
    suggestions.appendChild(li);
  });
});
