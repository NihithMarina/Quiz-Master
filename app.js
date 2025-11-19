// Quiz Application State Management
class QuizApp {
    constructor() {
        this.currentView = 'landing';
        this.selectedCategory = 'general';
        this.selectedDifficulty = 'easy';
        this.currentQuestions = [];
        this.currentQuestionIndex = 0;
        this.userAnswers = [];
        this.timeLeft = 0;
        this.timerInterval = null;
        this.accumulatedTime = {};
        this.startTime = null;
        this.apiUrl = 'php/api.php'; // PHP API endpoint
        
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.showView('landing');
    }

    setupEventListeners() {
        // Category selection
        document.querySelectorAll('[data-category]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                document.querySelectorAll('[data-category]').forEach(b => b.classList.remove('active'));
                e.target.classList.add('active');
                this.selectedCategory = e.target.dataset.category;
            });
        });

        // Difficulty selection
        document.querySelectorAll('[data-difficulty]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                document.querySelectorAll('[data-difficulty]').forEach(b => b.classList.remove('active'));
                e.target.classList.add('active');
                this.selectedDifficulty = e.target.dataset.difficulty;
            });
        });

        // Start quiz
        document.getElementById('start-quiz-btn').addEventListener('click', () => {
            this.startQuiz();
        });

        // Quiz navigation
        document.getElementById('prev-btn').addEventListener('click', () => {
            this.previousQuestion();
        });

        document.getElementById('next-btn').addEventListener('click', () => {
            this.nextQuestion();
        });

        document.getElementById('submit-btn').addEventListener('click', () => {
            this.submitQuiz();
        });

        document.getElementById('quit-btn').addEventListener('click', () => {
            if (confirm('Are you sure you want to quit the quiz? Your progress will be lost.')) {
                this.resetQuiz();
            }
        });

        // Results actions
        document.getElementById('home-btn').addEventListener('click', () => {
            this.resetQuiz();
        });

        document.getElementById('restart-btn').addEventListener('click', () => {
            this.resetQuiz();
        });
    }

    showView(viewName) {
        document.querySelectorAll('.view').forEach(view => view.classList.remove('active'));
        document.getElementById(`${viewName}-view`).classList.add('active');
        this.currentView = viewName;
    }

    async startQuiz() {
        // Use local quiz data from quiz-data.js
        this.useFallbackData();
    }

    useFallbackData() {
        // Fallback quiz data (in case PHP is not installed)
        // Using QUIZ_DATA from quiz-data.js
        const questions = QUIZ_DATA[this.selectedCategory]?.[this.selectedDifficulty];
        
        if (!questions || questions.length === 0) {
            alert('No questions found for this selection.');
            return;
        }

        this.currentQuestions = questions;
        this.currentQuestionIndex = 0;
        this.userAnswers = questions.map(q => ({
            questionId: q.id,
            selectedOptionIndex: null,
            timeSpent: 0,
            isCorrect: false
        }));
        this.accumulatedTime = {};

        this.showView('quiz');
        this.displayQuestion();
        this.startTimer();
    }

    displayQuestion() {
        const question = this.currentQuestions[this.currentQuestionIndex];
        const totalQuestions = this.currentQuestions.length;

        // Update progress
        document.getElementById('current-question').textContent = this.currentQuestionIndex + 1;
        document.getElementById('total-questions').textContent = totalQuestions;
        
        const progressPercentage = ((this.currentQuestionIndex + 1) / totalQuestions) * 100;
        document.getElementById('progress-fill').style.width = `${progressPercentage}%`;

        // Display question
        document.getElementById('question-text').textContent = question.question;

        // Display options
        const optionsContainer = document.getElementById('options-container');
        optionsContainer.innerHTML = '';

        question.options.forEach((option, index) => {
            const button = document.createElement('button');
            button.className = 'option-btn';
            button.innerHTML = `
                <span>${option}</span>
                <svg class="icon-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M9 12l2 2 4-4"/>
                </svg>
            `;

            // Check if this option was previously selected
            if (this.userAnswers[this.currentQuestionIndex].selectedOptionIndex === index) {
                button.classList.add('selected');
                button.querySelector('.icon-check').style.display = 'block';
            }

            button.addEventListener('click', () => this.selectOption(index));
            optionsContainer.appendChild(button);
        });

        // Update navigation buttons
        document.getElementById('prev-btn').disabled = this.currentQuestionIndex === 0;
        
        if (this.currentQuestionIndex === totalQuestions - 1) {
            document.getElementById('next-btn').style.display = 'none';
            document.getElementById('submit-btn').style.display = 'inline-flex';
        } else {
            document.getElementById('next-btn').style.display = 'inline-flex';
            document.getElementById('submit-btn').style.display = 'none';
        }
    }

    selectOption(optionIndex) {
        const question = this.currentQuestions[this.currentQuestionIndex];
        
        // Update answer
        this.userAnswers[this.currentQuestionIndex] = {
            ...this.userAnswers[this.currentQuestionIndex],
            selectedOptionIndex: optionIndex,
            isCorrect: optionIndex === question.answer
        };

        // Update UI
        document.querySelectorAll('.option-btn').forEach((btn, idx) => {
            btn.classList.remove('selected');
            btn.querySelector('.icon-check').style.display = 'none';
            
            if (idx === optionIndex) {
                btn.classList.add('selected');
                btn.querySelector('.icon-check').style.display = 'block';
            }
        });
    }

    startTimer() {
        const question = this.currentQuestions[this.currentQuestionIndex];
        this.timeLeft = question.timeLimit;
        this.startTime = Date.now();
        
        this.updateTimerDisplay();
        
        if (this.timerInterval) {
            clearInterval(this.timerInterval);
        }

        this.timerInterval = setInterval(() => {
            this.timeLeft--;
            this.updateTimerDisplay();

            if (this.timeLeft <= 0) {
                clearInterval(this.timerInterval);
                // Auto advance to next question or submit
                if (this.currentQuestionIndex < this.currentQuestions.length - 1) {
                    this.nextQuestion();
                } else {
                    this.submitQuiz();
                }
            }
        }, 1000);
    }

    updateTimerDisplay() {
        const minutes = Math.floor(this.timeLeft / 60);
        const seconds = this.timeLeft % 60;
        const display = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        document.getElementById('time-display').textContent = display;

        const timerElement = document.getElementById('timer');
        if (this.timeLeft <= 5) {
            timerElement.classList.add('warning');
        } else {
            timerElement.classList.remove('warning');
        }
    }

    saveTimeSpent() {
        if (!this.startTime) return;
        
        const elapsed = (Date.now() - this.startTime) / 1000;
        const questionId = this.currentQuestions[this.currentQuestionIndex].id;
        
        this.accumulatedTime[questionId] = (this.accumulatedTime[questionId] || 0) + elapsed;
    }

    nextQuestion() {
        if (this.currentQuestionIndex < this.currentQuestions.length - 1) {
            this.saveTimeSpent();
            clearInterval(this.timerInterval);
            this.currentQuestionIndex++;
            this.displayQuestion();
            this.startTimer();
        }
    }

    previousQuestion() {
        if (this.currentQuestionIndex > 0) {
            this.saveTimeSpent();
            clearInterval(this.timerInterval);
            this.currentQuestionIndex--;
            this.displayQuestion();
            this.startTimer();
        }
    }

    async submitQuiz() {
        this.saveTimeSpent();
        clearInterval(this.timerInterval);

        // Calculate final time spent for each answer
        this.userAnswers = this.userAnswers.map(answer => ({
            ...answer,
            timeSpent: Math.round(this.accumulatedTime[answer.questionId] || 0)
        }));

        // Calculate results
        const correctCount = this.userAnswers.filter(a => a.isCorrect).length;
        const total = this.currentQuestions.length;
        const percentage = Math.round((correctCount / total) * 100);

        // Submit results to PHP backend
        try {
            await fetch(this.apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    category: this.selectedCategory,
                    difficulty: this.selectedDifficulty,
                    score: correctCount,
                    totalQuestions: total,
                    percentage: percentage
                })
            });
        } catch (error) {
            console.error('Error submitting results:', error);
        }

        this.showView('results');
        this.displayResults();
    }

    displayResults() {
        const correctCount = this.userAnswers.filter(a => a.isCorrect).length;
        const incorrectCount = this.userAnswers.filter(a => !a.isCorrect && a.selectedOptionIndex !== null).length;
        const unansweredCount = this.userAnswers.filter(a => a.selectedOptionIndex === null).length;
        const total = this.currentQuestions.length;
        const percentage = Math.round((correctCount / total) * 100);

        // Display stats
        document.getElementById('score-percentage').textContent = `${percentage}%`;
        document.getElementById('correct-count').textContent = correctCount;
        document.getElementById('incorrect-count').textContent = incorrectCount;
        document.getElementById('skipped-count').textContent = unansweredCount;

        // Performance label
        const performanceLabel = document.getElementById('performance-label');
        if (percentage >= 80) {
            performanceLabel.textContent = 'Excellent!';
            performanceLabel.className = 'performance-label excellent';
        } else if (percentage >= 50) {
            performanceLabel.textContent = 'Good Job';
            performanceLabel.className = 'performance-label good';
        } else {
            performanceLabel.textContent = 'Needs Improvement';
            performanceLabel.className = 'performance-label needs-improvement';
        }

        // Draw charts
        this.drawPieChart(correctCount, incorrectCount, unansweredCount);
        this.drawBarChart();

        // Display detailed analysis
        this.displayAnalysis();
    }

    drawPieChart(correct, incorrect, unanswered) {
        const canvas = document.getElementById('pieChart');
        const ctx = canvas.getContext('2d');
        const centerX = canvas.width / 2;
        const centerY = canvas.height / 2;
        const radius = 80;
        const innerRadius = 60;

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        const total = correct + incorrect + unanswered;
        if (total === 0) return;

        const data = [
            { value: correct, color: '#10b981', label: 'Correct' },
            { value: incorrect, color: '#ef4444', label: 'Incorrect' },
            { value: unanswered, color: '#9ca3af', label: 'Unanswered' }
        ].filter(d => d.value > 0);

        let currentAngle = -Math.PI / 2;

        data.forEach(item => {
            const sliceAngle = (item.value / total) * 2 * Math.PI;

            // Draw outer arc
            ctx.beginPath();
            ctx.arc(centerX, centerY, radius, currentAngle, currentAngle + sliceAngle);
            ctx.arc(centerX, centerY, innerRadius, currentAngle + sliceAngle, currentAngle, true);
            ctx.closePath();
            ctx.fillStyle = item.color;
            ctx.fill();

            currentAngle += sliceAngle;
        });

        // Draw legend
        const legendContainer = document.getElementById('pie-legend');
        legendContainer.innerHTML = data.map(item => `
            <div class="legend-item">
                <div class="legend-color" style="background-color: ${item.color}"></div>
                <span>${item.label}</span>
            </div>
        `).join('');
    }

    drawBarChart() {
        const canvas = document.getElementById('barChart');
        const ctx = canvas.getContext('2d');
        const padding = 40;
        const chartWidth = canvas.width - padding * 2;
        const chartHeight = canvas.height - padding * 2;

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        const data = this.userAnswers.map((ans, i) => ({
            label: `Q${i + 1}`,
            value: ans.timeSpent
        }));

        const maxValue = Math.max(...data.map(d => d.value), 10);
        const barWidth = chartWidth / data.length - 10;

        // Draw axes
        ctx.strokeStyle = '#e5e7eb';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(padding, padding);
        ctx.lineTo(padding, canvas.height - padding);
        ctx.lineTo(canvas.width - padding, canvas.height - padding);
        ctx.stroke();

        // Draw bars
        data.forEach((item, i) => {
            const barHeight = (item.value / maxValue) * chartHeight;
            const x = padding + i * (chartWidth / data.length) + 5;
            const y = canvas.height - padding - barHeight;

            ctx.fillStyle = '#6366f1';
            ctx.fillRect(x, y, barWidth, barHeight);

            // Draw label
            ctx.fillStyle = '#6b7280';
            ctx.font = '12px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(item.label, x + barWidth / 2, canvas.height - padding + 20);

            // Draw value
            ctx.fillText(item.value + 's', x + barWidth / 2, y - 5);
        });

        // Draw Y-axis labels
        ctx.fillStyle = '#6b7280';
        ctx.font = '12px sans-serif';
        ctx.textAlign = 'right';
        for (let i = 0; i <= 5; i++) {
            const value = Math.round((maxValue / 5) * i);
            const y = canvas.height - padding - (chartHeight / 5) * i;
            ctx.fillText(value, padding - 10, y + 5);
        }
    }

    displayAnalysis() {
        const analysisContainer = document.getElementById('analysis-list');
        
        analysisContainer.innerHTML = this.currentQuestions.map((question, i) => {
            const userAnswer = this.userAnswers[i];
            const userOption = userAnswer.selectedOptionIndex !== null 
                ? question.options[userAnswer.selectedOptionIndex]
                : 'Unanswered';
            const correctOption = question.options[question.answer];
            const isCorrect = userAnswer.isCorrect;

            let statusClass = 'status-skipped';
            let statusText = 'Skipped';
            if (userAnswer.selectedOptionIndex !== null) {
                statusClass = isCorrect ? 'status-correct' : 'status-incorrect';
                statusText = isCorrect ? 'Correct' : 'Incorrect';
            }

            return `
                <div class="analysis-item">
                    <div class="analysis-question-header">
                        <h4 class="analysis-question">
                            <span class="question-number">Q${i + 1}.</span>
                            ${question.question}
                        </h4>
                        <span class="status-badge ${statusClass}">${statusText}</span>
                    </div>
                    <div class="analysis-details">
                        <div class="detail-item">
                            <span class="detail-label">Your Answer</span>
                            <span class="detail-value ${isCorrect ? 'correct' : 'incorrect'}">${userOption}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Correct Answer</span>
                            <span class="detail-value correct">${correctOption}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Time Spent</span>
                            <span class="detail-value neutral">${userAnswer.timeSpent}s</span>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    resetQuiz() {
        clearInterval(this.timerInterval);
        this.currentQuestions = [];
        this.currentQuestionIndex = 0;
        this.userAnswers = [];
        this.accumulatedTime = {};
        this.showView('landing');
    }
}

// Initialize the app when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new QuizApp();
});
