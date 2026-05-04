<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Plant Doctor - Amos Garden</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .doctor-container { max-width: 600px; margin: 40px auto; text-align: center; padding: 40px; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .doctor-container h2 { color: #1b4332; margin-bottom: 10px; font-size: 32px; }
        .doctor-container p { color: #555; margin-bottom: 30px; font-size: 16px; }
        
        .scanner-box { border: 3px dashed #52b788; border-radius: 12px; padding: 30px; position: relative; overflow: hidden; background-color: #f8fbf9; margin-bottom: 20px; }
        #imagePreview { max-width: 100%; max-height: 300px; border-radius: 8px; display: none; margin: 0 auto; object-fit: cover; }
        
        .scan-line { display: none; position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: #fca311; box-shadow: 0 0 15px #fca311; animation: scan 2s infinite linear; }
        @keyframes scan { 0% { top: 0; } 50% { top: 100%; } 100% { top: 0; } }

        .result-box { display: none; margin-top: 20px; padding: 20px; border-radius: 8px; text-align: left; background-color: #eef7f4; border-left: 5px solid #1b4332; }
        .result-title { font-size: 20px; font-weight: bold; margin-bottom: 10px; color: #1b4332; text-transform: capitalize; }
        .result-advice { font-size: 15px; line-height: 1.5; color: #333; }
        
        .custom-file-upload { display: inline-block; padding: 12px 24px; cursor: pointer; background-color: #1b4332; color: white; font-weight: bold; border-radius: 30px; transition: 0.3s; margin-top: 15px; }
        .custom-file-upload:hover { background-color: #2d6a4f; }
        .custom-file-upload.disabled { background-color: #ccc; cursor: not-allowed; }
        input[type="file"] { display: none; }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@latest/dist/tf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@teachablemachine/image@latest/dist/teachablemachine-image.min.js"></script>
</head>
<body style="background-color: #eef7f4;">

    <nav class="navbar">
        <div class="logo"> Amos Garden</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php">Shop</a></li>
            <li><a href="landscaping.php">Landscaping</a></li>
            <li><a href="plant_doctor.php" class="active" style="color: #52b788; font-weight: bold;"> Plant Doctor</a></li>
            <li><a href="cart.php">Cart</a></li>
            <?php if (isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true): ?>
                <li><a href="my_account.php" style="color: #1b4332; font-weight: bold;">Hi, <?php echo $_SESSION['customer_name']; ?>!</a></li>
            <?php else: ?>
                <li><a href="register.php" style="color: #52b788; font-weight: bold;">Sign Up / Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <button onclick="window.history.back();" class="btn-back">← Go Back</button>

    <div class="doctor-container">
        <h2>AI Plant Scanner </h2>
        <p>Upload a photo and our real TensorFlow AI will analyze the image right in your browser!</p>

        <h3 id="loadingText" style="color: #fca311; margin-bottom: 20px;"> Downloading AI Brain... Please wait.</h3>

        <div class="scanner-box" id="scannerBox">
            <label class="custom-file-upload disabled" id="uploadLabel">
                <input type="file" accept="image/*" capture="environment" id="plantImageInput" disabled>
                 Tap to Scan Plant
            </label>
            
            <img id="imagePreview" src="" alt="Plant Preview" crossorigin="anonymous">
            <div class="scan-line" id="scanLine"></div>
        </div>

        <h3 id="scanningText" style="display:none; color: #52b788; margin-bottom: 20px;">AI is analyzing pixels...</h3>

        <div class="result-box" id="resultBox">
            <div class="result-title" id="resultTitle"></div>
            <div class="result-advice" id="resultAdvice"></div>
            <button onclick="resetScanner()" class="btn-primary" style="margin-top: 20px; width: 100%;">Scan Another Image</button>
        </div>
    </div>

   <script>
        // PASTE YOUR UNIQUE TEACHABLE MACHINE LINK HERE:
        const URL = "https://teachablemachine.withgoogle.com/models/EhgmDlVTd/";

        let aiModel;
        const imageInput = document.getElementById('plantImageInput');
        const imagePreview = document.getElementById('imagePreview');
        const uploadLabel = document.getElementById('uploadLabel');
        const scanLine = document.getElementById('scanLine');
        const scanningText = document.getElementById('scanningText');
        const resultBox = document.getElementById('resultBox');
        const resultTitle = document.getElementById('resultTitle');
        const resultAdvice = document.getElementById('resultAdvice');
        const loadingText = document.getElementById('loadingText');

        // STEP 1: Load YOUR Custom AI Model
        async function init() {
            const modelURL = URL + "model.json";
            const metadataURL = URL + "metadata.json";

            // Load the model and metadata
            aiModel = await tmImage.load(modelURL, metadataURL);
            
            loadingText.style.display = 'none';
            uploadLabel.classList.remove('disabled');
            imageInput.disabled = false;
        }

        // Start loading the model immediately
        init();

        // STEP 2: When the user picks a photo
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                    
                    uploadLabel.style.display = 'none';
                    scanLine.style.display = 'block';
                    scanningText.style.display = 'block';
                    resultBox.style.display = 'none';
                }
                reader.readAsDataURL(file);
            }
        });

        // STEP 3: Diagnose the plant!
        imagePreview.onload = async function() {
            if (aiModel) {
                // Predict using your custom Teachable Machine model
                const predictions = await aiModel.predict(imagePreview);
                
                // Sort predictions by highest probability
                predictions.sort((a, b) => b.probability - a.probability);
                
                // Get the #1 best guess
                const bestGuess = predictions[0].className;
                const confidenceScore = Math.round(predictions[0].probability * 100);
                
                scanLine.style.display = 'none';
                scanningText.style.display = 'none';
                
                resultTitle.innerText = "Diagnosis: " + bestGuess;
                
                // Give dynamic advice based on what your AI found!
                let adviceText = "<strong>Confidence: " + confidenceScore + "%</strong><br><br>";
                
                if (bestGuess.includes("Healthy")) {
                    adviceText += "Great job! This plant looks perfectly healthy. Keep doing exactly what you are doing!";
                    resultBox.style.backgroundColor = "#d4edda"; // Green
                    resultTitle.style.color = "#155724";
                } else if (bestGuess.includes("Yellow") || bestGuess.includes("Overwatered")) {
                    adviceText += "Stop watering immediately! Let the top 2 inches of soil dry out completely before watering again to prevent root rot.";
                    resultBox.style.backgroundColor = "#fff3cd"; // Yellow
                    resultTitle.style.color = "#856404";
                } else if (bestGuess.includes("Brown") || bestGuess.includes("Sunburn")) {
                    adviceText += "This plant is getting too much direct sunlight. Move it to a spot with bright, indirect light.";
                    resultBox.style.backgroundColor = "#f8d7da"; // Red
                    resultTitle.style.color = "#721c24";
                } else {
                    adviceText += "We recommend monitoring your plant closely and adjusting its light and water.";
                    resultBox.style.backgroundColor = "#eef7f4"; // Default Green
                    resultTitle.style.color = "#1b4332";
                }
                
                resultAdvice.innerHTML = adviceText;
                resultBox.style.display = 'block';
            }
        };

        function resetScanner() {
            imageInput.value = "";
            imagePreview.src = "";
            imagePreview.style.display = 'none';
            resultBox.style.display = 'none';
            uploadLabel.style.display = 'inline-block';
        }
    </script>