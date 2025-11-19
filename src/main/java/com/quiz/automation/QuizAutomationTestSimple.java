package com.quiz.automation;

import java.io.File;
import java.io.FileOutputStream;
import java.io.PrintStream;
import java.time.Duration;
import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;
import java.util.logging.Level;

import org.apache.commons.io.FileUtils;
import org.openqa.selenium.By;
import org.openqa.selenium.OutputType;
import org.openqa.selenium.TakesScreenshot;
import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.chrome.ChromeDriver;
import org.openqa.selenium.chrome.ChromeDriverService;
import org.openqa.selenium.chrome.ChromeOptions;
import org.openqa.selenium.logging.LogType;
import org.openqa.selenium.logging.LoggingPreferences;
import org.openqa.selenium.support.ui.ExpectedConditions;
import org.openqa.selenium.support.ui.WebDriverWait;

/**
 * Quiz Application Selenium WebDriver Automation Test Script - Simplified Version
 * Test Scenario: Automate Quiz Application Interaction
 */
public class QuizAutomationTestSimple {
    
    private WebDriver driver;
    private WebDriverWait wait;
    private String quizUrl;
    private Map<String, Boolean> testResults;
    private String screenshotsDir;
    
    public QuizAutomationTestSimple() {
        this(null);
    }
    
    public QuizAutomationTestSimple(String quizUrl) {
        if (quizUrl == null) {
            // Use the local file path
            String currentDir = System.getProperty("user.dir");
            this.quizUrl = "file:///" + currentDir.replace("\\", "/") + "/index.html";
        } else {
            this.quizUrl = quizUrl;
        }
        
        this.testResults = new LinkedHashMap<>();
        testResults.put("landing_page", false);
        testResults.put("start_quiz", false);
        testResults.put("question_navigation", false);
        testResults.put("answer_selection", false);
        testResults.put("submit_quiz", false);
        testResults.put("score_verification", false);
        
        // Create screenshots directory
        this.screenshotsDir = System.getProperty("user.dir") + File.separator + "screenshots";
        File screenshotFolder = new File(screenshotsDir);
        if (!screenshotFolder.exists()) {
            screenshotFolder.mkdirs();
            System.out.println("Created screenshots directory: " + screenshotsDir);
        }
    }
    
    public void setupBrowser() {
        System.out.println("============================================================");
        System.out.println("Setting up Chrome WebDriver with logging...");
        System.out.println("============================================================");
        
        try {
            // Setup ChromeDriver service with logging
            String logFilePath = screenshotsDir + File.separator + "chromedriver.log";
            ChromeDriverService service = new ChromeDriverService.Builder()
                    .withLogOutput(new FileOutputStream(logFilePath))
                    .withVerbose(true)
                    .build();
            
            // Configure Chrome options
            ChromeOptions options = new ChromeOptions();
            // options.addArguments("--headless"); // Uncomment for headless mode
            options.addArguments("--disable-gpu");
            options.addArguments("--no-sandbox");
            options.addArguments("--disable-dev-shm-usage");
            options.addArguments("--window-size=1920,1080");
            options.addArguments("--remote-allow-origins=*");
            
            // Enable verbose Chrome logging
            options.addArguments("--enable-logging");
            options.addArguments("--v=1");
            
            // Configure logging preferences for browser logs
            LoggingPreferences logPrefs = new LoggingPreferences();
            logPrefs.enable(LogType.BROWSER, Level.ALL);
            logPrefs.enable(LogType.DRIVER, Level.ALL);
            logPrefs.enable(LogType.PERFORMANCE, Level.INFO);
            options.setCapability("goog:loggingPrefs", logPrefs);
            
            // Create driver with service and options
            this.driver = new ChromeDriver(service, options);
            this.driver.manage().timeouts().pageLoadTimeout(Duration.ofSeconds(30));
            this.wait = new WebDriverWait(driver, Duration.ofSeconds(10));
            
            System.out.println("✓ Browser setup completed");
            System.out.println("✓ ChromeDriver logs: " + logFilePath);
            System.out.println("✓ Browser logs will be captured\n");
            
        } catch (Exception e) {
            System.err.println("⚠ Error setting up browser with logging: " + e.getMessage());
            e.printStackTrace();
            throw new RuntimeException("Browser setup failed", e);
        }
    }
    
    public void saveBrowserLogs(String testName) {
        try {
            String logFilePath = screenshotsDir + File.separator + "browser_logs_" + testName + ".txt";
            PrintStream logStream = new PrintStream(new FileOutputStream(logFilePath));
            
            // Get browser logs
            org.openqa.selenium.logging.Logs logs = driver.manage().logs();
            
            // Save browser console logs
            logStream.println("========== BROWSER CONSOLE LOGS ==========");
            logs.get(LogType.BROWSER).forEach(logEntry -> {
                logStream.println(logEntry);
            });
            
            // Save driver logs
            logStream.println("\n========== DRIVER LOGS ==========");
            logs.get(LogType.DRIVER).forEach(logEntry -> {
                logStream.println(logEntry);
            });
            
            logStream.close();
            System.out.println("📝 Browser logs saved: browser_logs_" + testName + ".txt");
            
        } catch (Exception e) {
            System.out.println("⚠ Failed to save browser logs: " + e.getMessage());
        }
    }
    
    public void takeScreenshot(String filename) {
        try {
            File screenshot = ((TakesScreenshot) driver).getScreenshotAs(OutputType.FILE);
            String filepath = screenshotsDir + File.separator + filename;
            FileUtils.copyFile(screenshot, new File(filepath));
            System.out.println("📸 Screenshot saved: " + filename);
        } catch (Exception e) {
            System.out.println("⚠ Screenshot failed: " + e.getMessage());
        }
    }
    
    public void test1VerifyLandingPage() throws Exception {
        System.out.println("============================================================");
        System.out.println("TEST 1: Verify Landing Page");
        System.out.println("============================================================");
        
        try {
            driver.get(quizUrl);
            Thread.sleep(2000);
            
            System.out.println("URL: " + driver.getCurrentUrl());
            System.out.println("Title: " + driver.getTitle());
            
            WebElement landingView = wait.until(
                ExpectedConditions.visibilityOfElementLocated(By.id("landing-view"))
            );
            
            if (!landingView.getAttribute("class").contains("active")) {
                throw new AssertionError("Landing view is not active");
            }
            
            WebElement titleElement = driver.findElement(By.className("title"));
            if (!titleElement.getText().contains("Quiz Master")) {
                throw new AssertionError("Title not found");
            }
            System.out.println("Page Title Element: " + titleElement.getText());
            
            List<WebElement> categoryButtons = driver.findElements(By.cssSelector("[data-category]"));
            System.out.println("Category Buttons Found: " + categoryButtons.size());
            
            List<WebElement> difficultyButtons = driver.findElements(By.cssSelector("[data-difficulty]"));
            System.out.println("Difficulty Buttons Found: " + difficultyButtons.size());
            
            WebElement startButton = driver.findElement(By.id("start-quiz-btn"));
            if (!startButton.isDisplayed()) {
                throw new AssertionError("Start Quiz button not found");
            }
            System.out.println("✓ Start Quiz button is displayed");
            
            takeScreenshot("01_landing_page.png");
            
            testResults.put("landing_page", true);
            System.out.println("✓ TEST 1 PASSED: Landing page verified successfully\n");
            
        } catch (Exception e) {
            System.out.println("✗ TEST 1 FAILED: " + e.getMessage() + "\n");
            throw e;
        }
    }
    
    public void test2StartQuiz() throws Exception {
        System.out.println("============================================================");
        System.out.println("TEST 2: Start Quiz");
        System.out.println("============================================================");
        
        try {
            WebElement generalButton = driver.findElement(By.cssSelector("[data-category='general']"));
            generalButton.click();
            System.out.println("✓ Selected Category: General");
            Thread.sleep(500);
            
            WebElement easyButton = driver.findElement(By.cssSelector("[data-difficulty='easy']"));
            easyButton.click();
            System.out.println("✓ Selected Difficulty: Easy");
            Thread.sleep(500);
            
            WebElement startButton = driver.findElement(By.id("start-quiz-btn"));
            startButton.click();
            System.out.println("✓ Clicked Start Quiz button");
            Thread.sleep(2000);
            
            WebElement quizView = wait.until(
                ExpectedConditions.visibilityOfElementLocated(By.id("quiz-view"))
            );
            if (!quizView.getAttribute("class").contains("active")) {
                throw new AssertionError("Quiz view is not active");
            }
            
            WebElement questionText = wait.until(
                ExpectedConditions.visibilityOfElementLocated(By.id("question-text"))
            );
            String firstQuestion = questionText.getText();
            System.out.println("First Question Displayed: " + firstQuestion);
            
            String currentQuestion = driver.findElement(By.id("current-question")).getText();
            String totalQuestions = driver.findElement(By.id("total-questions")).getText();
            System.out.println("Question Counter: " + currentQuestion + " of " + totalQuestions);
            
            WebElement timerDisplay = driver.findElement(By.id("time-display"));
            if (!timerDisplay.isDisplayed()) {
                throw new AssertionError("Timer not displayed");
            }
            System.out.println("Timer: " + timerDisplay.getText());
            
            takeScreenshot("02_first_question.png");
            
            testResults.put("start_quiz", true);
            System.out.println("✓ TEST 2 PASSED: Quiz started successfully\n");
            
        } catch (Exception e) {
            System.out.println("✗ TEST 2 FAILED: " + e.getMessage() + "\n");
            throw e;
        }
    }
    
    public void test3QuestionNavigationAndAnswerSelection() throws Exception {
        System.out.println("============================================================");
        System.out.println("TEST 3: Question Navigation & Answer Selection");
        System.out.println("============================================================");
        
        try {
            String totalQuestionsText = driver.findElement(By.id("total-questions")).getText();
            int totalQuestions = Integer.parseInt(totalQuestionsText);
            System.out.println("Total Questions: " + totalQuestions);
            
            int[] answerIndices = {2, 1, 2, 2, 1};
            
            for (int questionNum = 1; questionNum <= totalQuestions; questionNum++) {
                System.out.println("\n--- Question " + questionNum + " ---");
                
                WebElement questionTextElement = wait.until(
                    ExpectedConditions.visibilityOfElementLocated(By.id("question-text"))
                );
                String questionText = questionTextElement.getText();
                System.out.println("Question: " + questionText);
                
                List<WebElement> options = wait.until(
                    ExpectedConditions.presenceOfAllElementsLocatedBy(By.className("option-btn"))
                );
                System.out.println("Number of Options: " + options.size());
                
                for (int idx = 0; idx < options.size(); idx++) {
                    String optionText = options.get(idx).findElement(By.tagName("span")).getText();
                    System.out.println("  Option " + idx + ": " + optionText);
                }
                
                int answerIndex = (questionNum <= answerIndices.length) ? 
                                 answerIndices[questionNum - 1] : 0;
                
                options = driver.findElements(By.className("option-btn"));
                WebElement selectedOption = options.get(answerIndex);
                String selectedText = selectedOption.findElement(By.tagName("span")).getText();
                
                selectedOption.click();
                System.out.println("✓ Selected Answer " + answerIndex + ": " + selectedText);
                Thread.sleep(1000);
                
                if (!selectedOption.getAttribute("class").contains("selected")) {
                    throw new AssertionError("Option " + answerIndex + " not selected");
                }
                
                if (questionNum < totalQuestions) {
                    WebElement nextButton = driver.findElement(By.id("next-btn"));
                    if (!nextButton.isDisplayed()) {
                        throw new AssertionError("Next button not displayed");
                    }
                    nextButton.click();
                    System.out.println("✓ Clicked Next button");
                    Thread.sleep(1500);
                } else {
                    System.out.println("✓ Last question reached");
                    takeScreenshot("03_last_question_answered.png");
                }
            }
            
            testResults.put("question_navigation", true);
            testResults.put("answer_selection", true);
            System.out.println("\n✓ TEST 3 PASSED: All questions answered successfully\n");
            
        } catch (Exception e) {
            System.out.println("\n✗ TEST 3 FAILED: " + e.getMessage() + "\n");
            throw e;
        }
    }
    
    public void test4SubmitQuiz() throws Exception {
        System.out.println("============================================================");
        System.out.println("TEST 4: Submit Quiz");
        System.out.println("============================================================");
        
        try {
            WebElement submitButton = wait.until(
                ExpectedConditions.elementToBeClickable(By.id("submit-btn"))
            );
            if (!submitButton.isDisplayed()) {
                throw new AssertionError("Submit button not displayed");
            }
            System.out.println("✓ Submit button is visible");
            
            submitButton.click();
            System.out.println("✓ Clicked Submit button");
            Thread.sleep(2000);
            
            WebElement resultsView = wait.until(
                ExpectedConditions.visibilityOfElementLocated(By.id("results-view"))
            );
            if (!resultsView.getAttribute("class").contains("active")) {
                throw new AssertionError("Results view is not active");
            }
            System.out.println("✓ Results view is displayed");
            
            takeScreenshot("04_quiz_results.png");
            
            testResults.put("submit_quiz", true);
            System.out.println("✓ TEST 4 PASSED: Quiz submitted successfully\n");
            
        } catch (Exception e) {
            System.out.println("✗ TEST 4 FAILED: " + e.getMessage() + "\n");
            throw e;
        }
    }
    
    public void test5ScoreCalculation() throws Exception {
        System.out.println("============================================================");
        System.out.println("TEST 5: Score Calculation & Verification");
        System.out.println("============================================================");
        
        try {
            WebElement resultsTitle = wait.until(
                ExpectedConditions.visibilityOfElementLocated(By.className("results-title"))
            );
            System.out.println("Results Title: " + resultsTitle.getText());
            
            String scorePercentage = driver.findElement(By.id("score-percentage")).getText();
            System.out.println("Score Percentage: " + scorePercentage);
            
            String correctCount = driver.findElement(By.id("correct-count")).getText();
            System.out.println("Correct Answers: " + correctCount);
            
            String incorrectCount = driver.findElement(By.id("incorrect-count")).getText();
            System.out.println("Incorrect Answers: " + incorrectCount);
            
            String skippedCount = driver.findElement(By.id("skipped-count")).getText();
            System.out.println("Skipped Questions: " + skippedCount);
            
            String performanceLabel = driver.findElement(By.id("performance-label")).getText();
            System.out.println("Performance: " + performanceLabel);
            
            int correct = Integer.parseInt(correctCount);
            int incorrect = Integer.parseInt(incorrectCount);
            int skipped = Integer.parseInt(skippedCount);
            int total = correct + incorrect + skipped;
            
            System.out.println("\nTotal Questions: " + total);
            
            int expectedPercentage = (total > 0) ? (correct * 100 / total) : 0;
            int actualPercentage = Integer.parseInt(scorePercentage.replace("%", ""));
            
            System.out.println("Expected Percentage: " + expectedPercentage + "%");
            System.out.println("Actual Percentage: " + actualPercentage + "%");
            
            if (actualPercentage != expectedPercentage) {
                throw new AssertionError("Score mismatch: Expected " + expectedPercentage + 
                                       "%, Got " + actualPercentage + "%");
            }
            
            WebElement analysisList = driver.findElement(By.id("analysis-list"));
            List<WebElement> analysisItems = analysisList.findElements(By.className("analysis-item"));
            System.out.println("\nDetailed Analysis Items: " + analysisItems.size());
            
            System.out.println("\n--- Detailed Analysis ---");
            for (int idx = 0; idx < analysisItems.size(); idx++) {
                WebElement statusBadge = analysisItems.get(idx).findElement(By.className("status-badge"));
                System.out.println("Q" + (idx + 1) + ": " + statusBadge.getText());
            }
            
            WebElement pieChart = driver.findElement(By.id("pieChart"));
            WebElement barChart = driver.findElement(By.id("barChart"));
            System.out.println("\n✓ Pie Chart displayed: " + pieChart.isDisplayed());
            System.out.println("✓ Bar Chart displayed: " + barChart.isDisplayed());
            
            takeScreenshot("05_detailed_analysis.png");
            
            testResults.put("score_verification", true);
            System.out.println("\n✓ TEST 5 PASSED: Score verification completed successfully\n");
            
        } catch (Exception e) {
            System.out.println("\n✗ TEST 5 FAILED: " + e.getMessage() + "\n");
            throw e;
        }
    }
    
    public void printTestSummary() {
        System.out.println("============================================================");
        System.out.println("TEST EXECUTION SUMMARY");
        System.out.println("============================================================");
        
        for (Map.Entry<String, Boolean> entry : testResults.entrySet()) {
            String testName = entry.getKey().replace("_", " ");
            testName = testName.substring(0, 1).toUpperCase() + testName.substring(1);
            String status = entry.getValue() ? "✓ PASSED" : "✗ FAILED";
            System.out.println(testName + ": " + status);
        }
        
        int totalTests = testResults.size();
        long passedTests = testResults.values().stream().filter(v -> v).count();
        
        System.out.println("\nTotal Tests: " + totalTests);
        System.out.println("Passed: " + passedTests);
        System.out.println("Failed: " + (totalTests - passedTests));
        System.out.println(String.format("Success Rate: %.2f%%", (passedTests * 100.0 / totalTests)));
        System.out.println("============================================================");
    }
    
    public void cleanup() {
        if (driver != null) {
            try {
                // Save final browser logs before closing
                System.out.println("\nSaving final browser logs...");
                saveBrowserLogs("final");
                
                Thread.sleep(3000);
                driver.quit();
                System.out.println("✓ Browser closed successfully");
            } catch (InterruptedException e) {
                e.printStackTrace();
            }
        }
    }
    
    public void runAllTests() {
        try {
            setupBrowser();
            test1VerifyLandingPage();
            saveBrowserLogs("test1_landing_page");
            
            test2StartQuiz();
            saveBrowserLogs("test2_start_quiz");
            
            test3QuestionNavigationAndAnswerSelection();
            saveBrowserLogs("test3_question_navigation");
            
            test4SubmitQuiz();
            saveBrowserLogs("test4_submit_quiz");
            
            test5ScoreCalculation();
            saveBrowserLogs("test5_score_calculation");
            
            printTestSummary();
            
        } catch (Exception e) {
            System.out.println("\n============================================================");
            System.out.println("CRITICAL ERROR: " + e.getMessage());
            System.out.println("============================================================");
            e.printStackTrace();
            printTestSummary();
            
        } finally {
            cleanup();
        }
    }
    
    public static void main(String[] args) {
        System.out.println("\n============================================================");
        System.out.println("QUIZ APPLICATION AUTOMATION TEST SUITE");
        System.out.println("Using: Selenium WebDriver");
        System.out.println("============================================================\n");
        
        QuizAutomationTestSimple testSuite = new QuizAutomationTestSimple();
        testSuite.runAllTests();
    }
}
