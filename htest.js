// Frequency Test Variables
let currentFrequencyIndex = 0;
const frequencies = [500, 1000, 2000, 4000, 8000];
let feedbackData = [];
let audioContext, oscillator, gainNode;

// Word Test Variables
const words = [
  { audio: 'audio/word1.mp3', correct: 0, options: ["chain", "main", "gain", "range"] },
  { audio: 'audio/word2.mp3', correct: 1, options: ["book", "cook", "hook", "shook"] },
  { audio: 'audio/word3.mp3', correct: 2, options: ["hook", "look", "book", "took"] },
  { audio: 'audio/word4.mp3', correct: 3, options: ["bite", "hike", "like", "kite"] },
  { audio: 'audio/word5.mp3', correct: 0, options: ["test", "best", "guest", "waste"] },
  {
    audio: 'audio/teacher student.mp3',
    correct: 0,
    options: [
      "Teacher-student on homework",
      "Friends planning outing",
      "Team discussing project",
      "Customer with salesperson"
    ]
  },
  {
    audio: 'audio/picnic.mp3',
    correct: 3,
    options: [
      "Teacher-student on homework",
      "Chefs planning a dish",
      "Team discussing project",
      "Friends on picnic"
    ]
  }
];
let currentWord = 0;
let score = 0;
let userSelection = null;

// Standard hearing levels for frequencies in dB
const normalLevels = { 500: 40, 1000: 35, 2000: 30, 4000: 25, 8000: 20 };

// Shuffle function for array
function shuffleArray(array) {
  return array.sort(() => Math.random() - 0.5);
}

// Start Frequency Test
function startFrequencyTest() {
  document.querySelector('#frequency-test button').style.display = 'none';
  playFrequencySound();
}

function playFrequencySound() {
  const currentFrequency = frequencies[currentFrequencyIndex];
  audioContext = new (window.AudioContext || window.webkitAudioContext)();
  oscillator = audioContext.createOscillator();
  oscillator.type = "sine";
  oscillator.frequency.setValueAtTime(currentFrequency, audioContext.currentTime);
  gainNode = audioContext.createGain();

  document.getElementById('volumeSlider').value = 0;
  gainNode.gain.setValueAtTime(0, audioContext.currentTime);

  oscillator.connect(gainNode);
  gainNode.connect(audioContext.destination);
  oscillator.start();

  document.getElementById('feedback-section').style.display = 'block';
  document.getElementById('current-frequency').innerHTML = `Testing frequency: ${currentFrequency} Hz`;
}

function adjustVolume(change) {
  const slider = document.getElementById('volumeSlider');
  slider.value = Math.max(0, Math.min(100, parseInt(slider.value) + change));
  updateVolumeDisplay();
}

function updateVolumeDisplay() {
  const volume = document.getElementById('volumeSlider').value;
  document.getElementById('volumeDisplay').innerText = volume;
  gainNode.gain.setValueAtTime(volume / 100, audioContext.currentTime);
}

function submitFeedback() {
  const volume = document.getElementById('volumeSlider').value;
  feedbackData.push({ frequency: frequencies[currentFrequencyIndex], volume: Math.min(volume, 100) });
  oscillator.stop();
  currentFrequencyIndex++;

  document.getElementById('feedback-section').style.display = 'none';
  document.getElementById('volumeDisplay').innerText = "0";

  if (currentFrequencyIndex < frequencies.length) {
    playFrequencySound();
  } else {
    startWordTest();
  }
}

// Start Word Test
function startWordTest() {
  // Shuffle options for each word
  words.forEach(word => {
    const shuffledOptions = shuffleArray([...word.options]); // Create a shuffled copy
    word.shuffledOptions = shuffledOptions; // Store the shuffled options
    word.shuffledCorrect = shuffledOptions.indexOf(word.options[word.correct]); // Update correct index
  });

  document.getElementById('frequency-test').style.display = 'none';
  document.getElementById('word-test').style.display = 'block';
  playWord();
}

function playWord() {
  if (currentWord < words.length) {
    const audio = new Audio(words[currentWord].audio);
    audio.play();

    const optionsContainer = document.getElementById("optionsContainer");
    optionsContainer.style.display = "flex";
    words[currentWord].shuffledOptions.forEach((option, index) => {
      document.getElementById(`option${index}`).innerText = option;
    });

    document.getElementById("submitButton").style.display = "none";
    userSelection = null;
  }
}

function selectAnswer(optionIndex) {
  userSelection = optionIndex;
  document.getElementById("submitButton").style.display = "block";
}

function submitAnswer() {

  debugger;
  if (userSelection !== null) {
    if (userSelection === words[currentWord].shuffledCorrect) score++;
    currentWord++;
    document.getElementById("optionsContainer").style.display = "none";
    document.getElementById("submitButton").style.display = "none";

    if (currentWord < words.length) {
      playWord();
    } else {
      calculateCombinedResult();
    }
  }
}

// Calculate and Display Combined Result
function calculateCombinedResult() {
  document.getElementById('word-test').style.display = 'none';
  document.getElementById('result-area').style.display = 'block';

  let frequencyScore = feedbackData.reduce((score, data) => {
    const deviation = Math.abs(data.volume - normalLevels[data.frequency]);
    return score + Math.max(0, 10 - deviation / 10);
  }, 0) / feedbackData.length;

  const wordTestScore = (score / words.length) * 10;
  const combinedScore = (frequencyScore + wordTestScore) / 2;

  const ctx = document.getElementById('hearingChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ["Frequency Test", "Word Test"],
      datasets: [{
        label: 'Hearing Test Results',
        data: [frequencyScore, wordTestScore],
        backgroundColor: combinedScore >= 8 ? '#4CAF50' : combinedScore >= 6 ? '#FF9800' : '#F44336'
      }]
    },
    options: {
      responsive: true,
      scales: { y: { beginAtZero: true, max: 10 } }
    }
  });

  const resultText = `Final Hearing Capacity Score: ${combinedScore.toFixed(1)} / 10.`;
  const evaluationText = combinedScore >= 8 ? "Normal hearing." : combinedScore >= 6 ? "Mild hearing loss." : "Significant hearing loss.";
  document.getElementById('finalResult').innerText = `${resultText} ${evaluationText}`;
}
