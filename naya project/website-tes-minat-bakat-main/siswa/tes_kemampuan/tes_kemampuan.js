let currentQuestion = 0;
let score = 0;
let questions = [];

async function loadQuestions() {
  const res = await fetch("soal.json");
  questions = await res.json();
  showQuestion();
}

function showQuestion() {
  const container = document.getElementById("quiz");
  const q = questions[currentQuestion];
  
  container.innerHTML = `
    <div class="question">${currentQuestion + 1}. ${q.pertanyaan}</div>
    <div class="options">
      ${q.opsi
        .map(
          (opt, i) => `
        <button onclick="nextQuestion(${i})">${opt}</button>
      `
        )
        .join("")}
    </div>
  `;
}

function nextQuestion(selected) {
  score += selected; // bisa dikembangkan nanti
  currentQuestion++;

  if (currentQuestion < questions.length) {
    showQuestion();
  } else {
    showResult();
  }
}

function showResult() {
  const container = document.getElementById("quiz");
  container.innerHTML = `
    <h2>Tes Selesai 🎉</h2>
    <p class="result">Kamu telah menjawab ${questions.length} pertanyaan.</p>
    <button onclick="location.reload()">Ulangi Tes</button>
  `;
}

window.onload = loadQuestions;
