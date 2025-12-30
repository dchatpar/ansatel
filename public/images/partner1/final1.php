<?php

// Set session to expire in 30 days
$cookieLifetime = 30 * 24 * 60 * 60;  // 30 days

// Set session cookie parameters: lifetime, path, domain, secure, httponly
session_set_cookie_params([
    'lifetime' => $cookieLifetime, // Set cookie to expire in 30 days
    'path' => '/', // Available across entire site
    'domain' => '', // Use default domain
    'secure' => true, // Set true for HTTPS
    'httponly' => true // Prevent JavaScript access
]);

// Start the session
session_start();

// Check if the session is already active
if (isset($_SESSION["userid"])) {
     header("Location: user.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Registration</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
         * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
        body {
            background-color: #faf5ff;
            color: #4a2c82;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            background-color: #8a63d2;
            color: white;
            padding: 15px 20px;
            display: flex;
            
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
           
    
        }
        .navbar-title {
            font-weight: 600;
            font-size: 1.2rem;
        }
        .navbar-icon {
            font-size: 1.3rem;
        }
        .container {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            max-width: 100%;
            
        }
        .page {
            display: none;
            height: 100%;
        }
        .page.active {
            display: flex;
            flex-direction: column;
        }
        h2 {
            font-size: 1.5rem;
            margin-bottom: 8px;
            color: #5e3a9e;
        }
        .subtitle {
            color: #7d7d7d;
            margin-bottom: 25px;
            font-size: 0.95rem;
            line-height: 1.4;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #5e3a9e;
        }
        input, select {
            width: 100%;
            padding: 14px;
            border: 1px solid #d9c7ff;
            border-radius: 10px;
            font-size: 1rem;
            background-color: white;
            color: #4a2c82;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #8a63d2;
            box-shadow: 0 0 0 2px rgba(138, 99, 210, 0.2);
        }
        .upload-area {
            border: 2px dashed #d9c7ff;
            border-radius: 15px;
            padding: 25px 15px;
            text-align: center;
            margin: 20px 0;
            background-color: white;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .upload-icon {
            font-size: 2.8rem;
            color: #8a63d2;
            margin-bottom: 15px;
        }
        .upload-text {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 1.1rem;
            color: #5e3a9e;
        }
        .upload-subtext {
            color: #7d7d7d;
            font-size: 0.95rem;
            margin-bottom: 20px;
            line-height: 1.4;
        }
        .btn {
            background-color: #8a63d2;
            color: white;
            border: none;
            padding: 16px;
            width: 100%;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.2s;
        }
        .btn:hover {
            background-color: #7a53c2;
        }
        .btn-secondary {
            background-color: white;
            color: #8a63d2;
            border: 1px solid #8a63d2;
        }
        .btn-secondary:hover {
            background-color: #f5f0ff;
        }
        .btn:disabled {
            background-color: #d9c7ff;
            cursor: not-allowed;
        }
        .progress-container {
            margin: 15px 0 25px;
        }
        .progress-bar {
            height: 8px;
            background-color: #e9e0ff;
            border-radius: 4px;
            overflow: hidden;
        }
        .progress {
            height: 100%;
            background-color: #8a63d2;
            width: 0%;
            transition: width 0.3s;
        }
        .progress-text {
            text-align: right;
            font-size: 0.85rem;
            color: #7d7d7d;
            margin-top: 6px;
        }
        .preview-container {
            margin: 15px 0;
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .preview-image {
            max-width: 100%;
            max-height: 250px;
            border-radius: 10px;
            border: 1px solid #e9e0ff;
            margin-bottom: 15px;
            object-fit: contain;
            background-color: #faf5ff;
        }
        .doc-status {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            padding: 14px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .doc-status.completed {
            background-color: #f1eaff;
        }
        .doc-icon {
            margin-right: 12px;
            font-size: 1.4rem;
            color: #8a63d2;
        }
        .doc-name {
            flex-grow: 1;
            font-weight: 500;
            color: #5e3a9e;
        }
        .doc-check {
            color: #8a63d2;
            font-size: 1.3rem;
            font-weight: bold;
        }
        .footer-nav {
            display: flex;
            justify-content: space-around;
            padding: 12px 0;
            background-color: white;
            border-top: 1px solid #e9e0ff;
        }
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #7d7d7d;
            font-size: 0.8rem;
        }
        .nav-icon {
            font-size: 1.4rem;
            margin-bottom: 4px;
        }
        .nav-item.active {
            color: #8a63d2;
        }
        .content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .scroll-content {
            flex: 1;
            overflow-y: auto;
        }
    </style>
</head>
<body>
   <div class="navbar">
        <div class="navbar-icon">←</div>
        <div class="navbar-title">Partner Registration</div>
        <div class="navbar-icon">⋮</div>
    </div>
   
    <div class="container">
        <form id="registration-form" action="" method="POST" enctype="multipart/form-data">
            <!-- Partner Info Page -->
            <div id="partner-info-page" class="page active">
                <h2>Partner Information</h2>
                <p class="subtitle">Please fill in your personal details</p>
                
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                    <div class="error-message" id="name-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    <div class="error-message" id="email-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" required>
                    <div class="error-message" id="dob-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="address1">Address Line 1</label>
                    <input type="text" id="address1" name="address1" placeholder="Street address, P.O. box" required>
                    <div class="error-message" id="address1-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="address2">Address Line 2</label>
                    <input type="text" id="address2" name="address2" placeholder="Apartment, suite, unit, building, floor">
                </div>
                
                <div class="form-group">
                    <label for="address3">Address Line 3</label>
                    <input type="text" id="address3" name="address3" placeholder="Additional address information">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="state">State</label>
                        <select id="state" name="state" required>
                            <option value="">Select State</option>
                            <!-- States will be populated by JavaScript -->
                        </select>
                        <div class="error-message" id="state-error"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="city">City</label>
                        <select id="city" name="city" required>
                            <option value="">Select City</option>
                            <!-- Cities will be populated based on state selection -->
                        </select>
                        <div class="error-message" id="city-error"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="pincode">PIN Code</label>
                    <input type="text" id="pincode" name="pincode" placeholder="Enter your PIN code" required maxlength="6">
                    <div class="error-message" id="pincode-error"></div>
                </div>
                
                <button type="button" id="next-to-docs" class="btn">Continue to Documents</button>
            </div>
            
            <!-- Partner Docs Page -->
            <div id="partner-docs-page" class="page">
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress" id="upload-progress"></div>
                    </div>
                    <div class="progress-text" id="progress-text">0/4 documents uploaded</div>
                </div>
                
                <div id="document-status">
                    <div class="doc-status" id="aadhar-status">
                        <span class="doc-icon">🆔</span>
                        <span class="doc-name">Aadhar Card</span>
                        <span class="doc-check">✓</span>
                    </div>
                    <div class="doc-status" id="pan-status">
                        <span class="doc-icon">💳</span>
                        <span class="doc-name">PAN Card</span>
                        <span class="doc-check"></span>
                    </div>
                    <div class="doc-status" id="dlf-status">
                        <span class="doc-icon">🚗</span>
                        <span class="doc-name">Driving License (Front)</span>
                        <span class="doc-check"></span>
                    </div>
                    <div class="doc-status" id="dlb-status">
                        <span class="doc-icon">🚗</span>
                        <span class="doc-name">Driving License (Back)</span>
                        <span class="doc-check"></span>
                    </div>
                </div>
                
                <h2 id="doc-title">Upload Aadhar Card</h2>
                <p class="subtitle" id="doc-subtitle">Regulations require you to upload this document. Don't worry, your data will stay safe and private.</p>
                
                <div class="upload-area" id="upload-area">
                    <div class="upload-icon">📁</div>
                    <div class="upload-text" id="upload-text">Choose an option to upload</div>
                    <p class="upload-subtext">Max file size: 10MB. Allowed formats: JPG, PNG</p>
                    
                    <div class="upload-options">
                        <input type="file" id="file-input" name="aadhar" accept="image/jpeg,image/png" style="display: none;">
                        <button type="button" class="btn btn-secondary" id="upload-file-btn">Upload File</button>
                        <button type="button" class="btn btn-secondary" id="take-photo-btn">Take Photo</button>
                    </div>
                </div>
                
                <div class="preview-container" id="preview-container" style="display: none;">
                    <img id="preview-image" class="preview-image" src="" alt="Document Preview">
                    <button type="button" id="change-document" class="btn btn-secondary" style="margin-top: 10px;">Change Document</button>
                </div>
                
                <button type="button" id="upload-btn" class="btn" disabled>Upload Document</button>
                <button type="button" id="back-to-info" class="btn btn-secondary">Back to Information</button>
                <button type="button" id="next-to-bank" class="btn" style="display: none;">Continue to Bank Details</button>
            </div>
            
            <!-- Bank Details Page -->
            <div id="bank-details-page" class="page">
                <h2>Bank Account Details</h2>
                <p class="subtitle">Please provide your bank account information for payouts</p>
                
                <div class="form-group">
                    <label for="account-holder">Account Holder Name</label>
                    <input type="text" id="account-holder" name="account_holder" placeholder="As per bank records" required>
                    <div class="error-message" id="account-holder-error"></div>
                    <p class="subtitle">Note: Account holder name must match with your full name provided earlier</p>
                </div>
                
                <div class="form-group">
                    <label for="account-number">Bank Account Number</label>
                    <input type="text" id="account-number" name="account_number" placeholder="Enter account number" required maxlength="18">
                    <div class="error-message" id="account-number-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="confirm-account-number">Confirm Account Number</label>
                    <input type="text" id="confirm-account-number" placeholder="Re-enter account number" required maxlength="18">
                    <div class="error-message" id="confirm-account-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="ifsc-code">IFSC Code</label>
                    <input type="text" id="ifsc-code" name="ifsc_code" placeholder="Enter 11-digit IFSC code" required maxlength="11">
                    <div class="error-message" id="ifsc-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="bank-name">Bank Name</label>
                    <input type="text" id="bank-name" name="bank_name">
                </div>
                
                <div class="form-group">
                    <label for="branch">Branch</label>
                    <input type="text" id="branch" name="branch">
                </div>
                
                <button type="button" id="back-to-docs" class="btn btn-secondary">Back to Documents</button>
                <button type="submit" id="submit-all" class="btn">Submit Registration</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Indian States and Cities data
            const indiaData = {
                "Andhra Pradesh": ["Visakhapatnam", "Vijayawada", "Guntur", "Nellore", "Tirupati"],
                "Delhi": ["New Delhi", "Central Delhi", "North Delhi", "South Delhi", "East Delhi"],
                "Gujarat": ["Ahmedabad", "Surat", "Vadodara", "Rajkot", "Bhavnagar"],
                "Karnataka": ["Bangalore", "Mysore", "Hubli", "Mangalore", "Belgaum"],
                "Maharashtra": ["Mumbai", "Pune", "Nagpur", "Nashik", "Aurangabad"],
                "Tamil Nadu": ["Chennai", "Coimbatore", "Madurai", "Tiruchirappalli", "Salem"],
                "Uttar Pradesh": ["Lucknow", "Kanpur", "Agra", "Varanasi", "Meerut"],
                "West Bengal": ["Kolkata", "Howrah", "Durgapur", "Asansol", "Siliguri"]
            };

            // Populate states dropdown
            const stateSelect = document.getElementById('state');
            Object.keys(indiaData).forEach(state => {
                const option = document.createElement('option');
                option.value = state;
                option.textContent = state;
                stateSelect.appendChild(option);
            });

            // Update cities when state changes
            stateSelect.addEventListener('change', function() {
                const citySelect = document.getElementById('city');
                citySelect.innerHTML = '<option value="">Select City</option>';
                
                if (this.value) {
                    indiaData[this.value].forEach(city => {
                        const option = document.createElement('option');
                        option.value = city;
                        option.textContent = city;
                        citySelect.appendChild(option);
                    });
                }
            });

            // Page navigation
            const infoPage = document.getElementById('partner-info-page');
            const docsPage = document.getElementById('partner-docs-page');
            const bankPage = document.getElementById('bank-details-page');
            const nextToDocsBtn = document.getElementById('next-to-docs');
            const backToInfoBtn = document.getElementById('back-to-info');
            const nextToBankBtn = document.getElementById('next-to-bank');
            const backToDocsBtn = document.getElementById('back-to-docs');
            const submitAllBtn = document.getElementById('submit-all');
            const form = document.getElementById('registration-form');
            const fullNameInput = document.getElementById('name');
            const accountHolderInput = document.getElementById('account-holder');

            // Validate info page before proceeding
            nextToDocsBtn.addEventListener('click', function() {
                if (validateInfoPage()) {
                    infoPage.classList.remove('active');
                    docsPage.classList.add('active');
                    updateDocumentUI(currentDocIndex);
                }
            });
            
            backToInfoBtn.addEventListener('click', function() {
                docsPage.classList.remove('active');
                infoPage.classList.add('active');
            });
            
            nextToBankBtn.addEventListener('click', function() {
                if (validateDocuments()) {
                    docsPage.classList.remove('active');
                    bankPage.classList.add('active');
                    // Set account holder name to match full name
                    accountHolderInput.value = fullNameInput.value;
                }
            });
            
            backToDocsBtn.addEventListener('click', function() {
                bankPage.classList.remove('active');
                docsPage.classList.add('active');
            });

            // Info page validation
            function validateInfoPage() {
                let isValid = true;
                
                // Name validation
                if (!fullNameInput.value.trim()) {
                    showError('name-error', 'Full name is required');
                    isValid = false;
                } else if (fullNameInput.value.trim().length < 3) {
                    showError('name-error', 'Name must be at least 3 characters');
                    isValid = false;
                } else {
                    hideError('name-error');
                }
                
                // Email validation
                const email = document.getElementById('email').value;
                if (!email) {
                    showError('email-error', 'Email is required');
                    isValid = false;
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    showError('email-error', 'Please enter a valid email');
                    isValid = false;
                } else {
                    hideError('email-error');
                }
                
                // Date of birth validation
                const dob = document.getElementById('dob').value;
                if (!dob) {
                    showError('dob-error', 'Date of birth is required');
                    isValid = false;
                } else {
                    const dobDate = new Date(dob);
                    const today = new Date();
                    let age = today.getFullYear() - dobDate.getFullYear();
                    const monthDiff = today.getMonth() - dobDate.getMonth();
                    
                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dobDate.getDate())) {
                        age--;
                    }
                    
                    if (age < 18) {
                        showError('dob-error', 'You must be at least 18 years old');
                        isValid = false;
                    } else {
                        hideError('dob-error');
                    }
                }
                
                // Address validation
                if (!document.getElementById('address1').value.trim()) {
                    showError('address1-error', 'Address line 1 is required');
                    isValid = false;
                } else {
                    hideError('address1-error');
                }
                
                // State validation
                if (!document.getElementById('state').value) {
                    showError('state-error', 'State is required');
                    isValid = false;
                } else {
                    hideError('state-error');
                }
                
                // City validation
                if (!document.getElementById('city').value) {
                    showError('city-error', 'City is required');
                    isValid = false;
                } else {
                    hideError('city-error');
                }
                
                // PIN code validation
                const pincode = document.getElementById('pincode').value;
                if (!pincode) {
                    showError('pincode-error', 'PIN code is required');
                    isValid = false;
                } else if (!/^\d{6}$/.test(pincode)) {
                    showError('pincode-error', 'PIN code must be 6 digits');
                    isValid = false;
                } else {
                    hideError('pincode-error');
                }
                
                return isValid;
            }

            // Document upload flow
            const documents = [
                { 
                    name: 'Aadhar Card', 
                    id: 'aadhar',
                    statusElement: document.getElementById('aadhar-status'),
                    file: null,
                    uploaded: false,
                    inputName: 'aadhar'
                },
                { 
                    name: 'PAN Card', 
                    id: 'pan',
                    statusElement: document.getElementById('pan-status'),
                    file: null,
                    uploaded: false,
                    inputName: 'pan'
                },
                { 
                    name: 'Driving License (Front)', 
                    id: 'dlf',
                    statusElement: document.getElementById('dlf-status'),
                    file: null,
                    uploaded: false,
                    inputName: 'dl_front'
                },
                { 
                    name: 'Driving License (Back)', 
                    id: 'dlb',
                    statusElement: document.getElementById('dlb-status'),
                    file: null,
                    uploaded: false,
                    inputName: 'dl_back'
                }
            ];
            
            let currentDocIndex = 0;
            const docTitle = document.getElementById('doc-title');
            const docSubtitle = document.getElementById('doc-subtitle');
            const uploadText = document.getElementById('upload-text');
            const uploadArea = document.getElementById('upload-area');
            const fileInput = document.getElementById('file-input');
            const uploadFileBtn = document.getElementById('upload-file-btn');
            const takePhotoBtn = document.getElementById('take-photo-btn');
            const previewContainer = document.getElementById('preview-container');
            const previewImage = document.getElementById('preview-image');
            const uploadBtn = document.getElementById('upload-btn');
            const changeDocumentBtn = document.getElementById('change-document');
            const progressBar = document.getElementById('upload-progress');
            const progressText = document.getElementById('progress-text');
            
            function updateDocumentUI(index) {
                const doc = documents[index];
                docTitle.textContent = `Upload ${doc.name}`;
                uploadText.textContent = 'Choose an option to upload';
                
                // Reset upload area
                previewContainer.style.display = 'none';
                uploadArea.style.display = 'block';
                uploadBtn.disabled = true;
                
                // Update progress
                const uploadedCount = documents.filter(d => d.uploaded).length;
                const progressPercent = (uploadedCount / documents.length) * 100;
                progressBar.style.width = `${progressPercent}%`;
                progressText.textContent = `${uploadedCount}/${documents.length} documents uploaded`;
                
                // Show/hide next to bank button
                if (uploadedCount === documents.length) {
                    nextToBankBtn.style.display = 'block';
                } else {
                    nextToBankBtn.style.display = 'none';
                }
            }
            
            function handleFileSelection(file) {
                if (file) {
                    // Check file size (max 10MB)
                    if (file.size > 10 * 1024 * 1024) {
                        alert('File size must be less than 10MB');
                        return;
                    }
                    
                    // Check file type
                    const validTypes = ['image/jpeg', 'image/png'];
                    if (!validTypes.includes(file.type)) {
                        alert('Only JPG and PNG files are allowed');
                        return;
                    }
                    
                    documents[currentDocIndex].file = file;
                    
                    // Create a file input for form submission if it doesn't exist
                    let fileInput = document.querySelector(`input[name="${documents[currentDocIndex].inputName}"]`);
                    if (!fileInput) {
                        fileInput = document.createElement('input');
                        fileInput.type = 'file';
                        fileInput.name = documents[currentDocIndex].inputName;
                        fileInput.style.display = 'none';
                        form.appendChild(fileInput);
                    }
                    
                    // Create a DataTransfer object to add the file
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    fileInput.files = dataTransfer.files;
                    
                    // Show preview
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        previewImage.src = event.target.result;
                        previewContainer.style.display = 'block';
                        uploadArea.style.display = 'none';
                        uploadBtn.disabled = false;
                    };
                    reader.readAsDataURL(file);
                    
                    uploadText.textContent = file.name;
                }
            }
            
            // File selection
            uploadFileBtn.addEventListener('click', function() {
                fileInput.click();
            });
            
            fileInput.addEventListener('change', function(e) {
                handleFileSelection(e.target.files[0]);
            });
            
            // Camera capture
            takePhotoBtn.addEventListener('click', function() {
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    alert('Camera access is not supported in your browser or device');
                    return;
                }

                // Create camera interface
                const cameraInterface = document.createElement('div');
                cameraInterface.className = 'camera-interface';
                
                const video = document.createElement('video');
                video.className = 'camera-preview';
                video.autoplay = true;
                video.playsInline = true;
                
                const controls = document.createElement('div');
                controls.className = 'camera-controls';
                
                const captureBtn = document.createElement('button');
                captureBtn.className = 'camera-btn capture-btn';
                captureBtn.innerHTML = '📷';
                
                const flipBtn = document.createElement('button');
                flipBtn.className = 'camera-btn flip-btn';
                flipBtn.innerHTML = '🔄';
                
                const closeBtn = document.createElement('button');
                closeBtn.className = 'camera-btn close-btn';
                closeBtn.innerHTML = '✖';
                
                controls.appendChild(flipBtn);
                controls.appendChild(captureBtn);
                controls.appendChild(closeBtn);
                cameraInterface.appendChild(video);
                cameraInterface.appendChild(controls);
                document.body.appendChild(cameraInterface);
                
                let stream = null;
                let facingMode = 'environment'; // Default to back camera
                
                // Start camera
                function startCamera() {
                    navigator.mediaDevices.getUserMedia({
                        video: { 
                            facingMode: facingMode,
                            width: { ideal: 1280 },
                            height: { ideal: 720 }
                        },
                        audio: false
                    }).then(function(s) {
                        stream = s;
                        video.srcObject = stream;
                    }).catch(function(err) {
                        console.error("Camera error: ", err);
                        alert('Could not access the camera: ' + err.message);
                        document.body.removeChild(cameraInterface);
                    });
                }
                
                // Flip camera
                flipBtn.addEventListener('click', function() {
                    facingMode = facingMode === 'user' ? 'environment' : 'user';
                    if (stream) {
                        stream.getTracks().forEach(track => track.stop());
                    }
                    startCamera();
                });
                
                // Capture photo
                captureBtn.addEventListener('click', function() {
                    const canvas = document.createElement('canvas');
                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                    
                    canvas.toBlob(function(blob) {
                        const file = new File([blob], 'capture.jpg', { type: 'image/jpeg' });
                        handleFileSelection(file);
                        
                        // Stop camera and remove interface
                        if (stream) {
                            stream.getTracks().forEach(track => track.stop());
                        }
                        document.body.removeChild(cameraInterface);
                    }, 'image/jpeg', 0.9);
                });
                
                // Close camera
                closeBtn.addEventListener('click', function() {
                    if (stream) {
                        stream.getTracks().forEach(track => track.stop());
                    }
                    document.body.removeChild(cameraInterface);
                });
                
                // Start the camera
                startCamera();
            });
            
            // Change document button
            changeDocumentBtn.addEventListener('click', function() {
                previewContainer.style.display = 'none';
                uploadArea.style.display = 'block';
                fileInput.value = ''; // Reset file input
            });
            
            // Upload button
            uploadBtn.addEventListener('click', function() {
                // Simulate upload process
                uploadBtn.disabled = true;
                uploadBtn.textContent = 'Uploading...';
                
                setTimeout(function() {
                    // Mark as uploaded
                    documents[currentDocIndex].uploaded = true;
                    documents[currentDocIndex].statusElement.classList.add('completed');
                    documents[currentDocIndex].statusElement.querySelector('.doc-check').textContent = '✓';
                    
                    // Move to next document or finish
                    const nextIndex = currentDocIndex + 1;
                    if (nextIndex < documents.length) {
                        currentDocIndex = nextIndex;
                        updateDocumentUI(currentDocIndex);
                    } else {
                        // All documents uploaded
                        docTitle.textContent = 'All documents uploaded!';
                        docSubtitle.textContent = 'Thank you for submitting all required documents.';
                        uploadArea.style.display = 'none';
                        previewContainer.style.display = 'none';
                        uploadBtn.style.display = 'none';
                        nextToBankBtn.style.display = 'block';
                        
                        // Update progress to 100%
                        progressBar.style.width = '100%';
                        progressText.textContent = `${documents.length}/${documents.length} documents uploaded`;
                    }
                    
                    uploadBtn.disabled = false;
                    uploadBtn.textContent = 'Upload Document';
                }, 1500); // Simulate network delay
            });
            
            function validateDocuments() {
                const unuploaded = documents.filter(doc => !doc.uploaded);
                if (unuploaded.length > 0) {
                    alert(`Please upload all documents. ${unuploaded.length} remaining.`);
                    return false;
                }
                return true;
            }
            
            // Bank details validation
            function validateBankDetails() {
                let isValid = true;
                
                // Account holder name validation
                const accountHolder = document.getElementById('account-holder').value.trim();
                const fullName = fullNameInput.value.trim();
                
                if (!accountHolder) {
                    showError('account-holder-error', 'Account holder name is required');
                    isValid = false;
                } else if (accountHolder.toLowerCase() !== fullName.toLowerCase()) {
                    showError('account-holder-error', 'Account holder name must match your full name');
                    isValid = false;
                } else {
                    hideError('account-holder-error');
                }
                
                // Account number validation
                const accountNumber = document.getElementById('account-number').value.trim();
                if (!accountNumber) {
                    showError('account-number-error', 'Account number is required');
                    isValid = false;
                } else if (!/^\d{9,18}$/.test(accountNumber)) {
                    showError('account-number-error', 'Account number must be 9-18 digits');
                    isValid = false;
                } else {
                    hideError('account-number-error');
                }
                
                // Confirm account number validation
                const confirmAccount = document.getElementById('confirm-account-number').value.trim();
                if (!confirmAccount) {
                    showError('confirm-account-error', 'Please confirm account number');
                    isValid = false;
                } else if (confirmAccount !== accountNumber) {
                    showError('confirm-account-error', 'Account numbers do not match');
                    isValid = false;
                } else {
                    hideError('confirm-account-error');
                }
                
                // IFSC code validation
                const ifscCode = document.getElementById('ifsc-code').value.trim();
                if (!ifscCode) {
                    showError('ifsc-error', 'IFSC code is required');
                    isValid = false;
                } else if (!/^[A-Za-z]{4}0[A-Za-z0-9]{6}$/.test(ifscCode)) {
                    showError('ifsc-error', 'Invalid IFSC code format');
                    isValid = false;
                } else {
                    hideError('ifsc-error');
                    // Here you would typically call an API to validate IFSC and get bank details
                    // For demo, we'll just set some dummy values
                    document.getElementById('bank-name').value = 'Sample Bank';
                    document.getElementById('branch').value = 'Sample Branch';
                }
                
                return isValid;
            }
            
            // Helper functions for error messages
            function showError(elementId, message) {
                const element = document.getElementById(elementId);
                element.textContent = message;
                element.style.display = 'block';
            }
            
            function hideError(elementId) {
                const element = document.getElementById(elementId);
                element.style.display = 'none';
            }
        });
    </script>
</body>
</html>
<?php

if (isset($_POST['email'])) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Database config
    $host = 'localhost';
    $db = 'u362391755_partner';
    $user = 'u362391755_partner';
    $pass = 'Partner@@@123';

    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        showErrorAndExit('Database Error', $conn->connect_error);
    }

    $uploadDir = 'uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    function showErrorAndExit($title, $message) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        Swal.fire({
          icon: 'error',
          title: '".addslashes($title)."',
          text: '".addslashes($message)."'
        }).then(() => {
          window.history.back();
        });
        </script>";
        exit();
    }

    function handleFileUpload($fileField, $required = true) {
        global $uploadDir;

        if (!isset($_FILES[$fileField]) || $_FILES[$fileField]['error'] !== UPLOAD_ERR_OK) {
            if ($required) {
                showErrorAndExit('Missing File', "Please upload $fileField.");
            }
            return null;
        }

        $fileTmpPath = $_FILES[$fileField]['tmp_name'];
        $fileName = $_FILES[$fileField]['name'];
        $fileSize = $_FILES[$fileField]['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Validate size
        if ($fileSize > 10 * 1024 * 1024) {
            showErrorAndExit('File Too Large', "File size exceeds 10MB limit for $fileField.");
        }

        // Validate extension
        $allowedExtensions = ['jpg', 'jpeg', 'png'];
        if (!in_array($fileExtension, $allowedExtensions)) {
            showErrorAndExit('Invalid File Type', "Only JPG, JPEG, PNG files allowed for $fileField.");
        }

        // Validate MIME type
        $allowedMimeTypes = ['image/jpeg', 'image/png'];
        $mimeType = mime_content_type($fileTmpPath);
        if (!in_array($mimeType, $allowedMimeTypes)) {
            showErrorAndExit('Invalid MIME Type', "Uploaded file is not a valid image for $fileField.");
        }

        // Validate actual image
        if (getimagesize($fileTmpPath) === false) {
            showErrorAndExit('Invalid Image', "Uploaded file is not a real image for $fileField.");
        }

        // Save file
        $newFileName = uniqid() . '.' . $fileExtension;
        $destination = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destination)) {
            return $destination;
        } else {
            showErrorAndExit('Upload Failed', "Failed to upload $fileField.");
        }
    }

    // Collect form data
    $phone = $_SESSION['phone'] ?? '7016364407';
    $email = $_POST['email'] ?? '';
    $name = $_POST['name'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $address1 = $_POST['address1'] ?? '';
    $address2 = $_POST['address2'] ?? '';
    $address3 = $_POST['address3'] ?? '';
    $city = $_POST['city'] ?? '';
    $state = $_POST['state'] ?? '';
    $pincode = $_POST['pincode'] ?? '';
    $total_order = $_POST['total_order'] ?? 0;
    $todays_earning = $_POST['todays_earning'] ?? 0.00;
    $bank_name = $_POST['bank_name'] ?? '';
    $account_holder_name = $_POST['account_holder'] ?? '';
    $account_number = $_POST['account_number'] ?? '';
    $ifsc_code = $_POST['ifsc_code'] ?? '';
    $branch = $_POST['branch'] ?? '';
    $partnerid = explode('@', $email)[0];

    // Step 1: Check Duplicate Email
    $checkEmail = $conn->prepare("SELECT email FROM partner_details WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $checkEmail->store_result();
    if ($checkEmail->num_rows > 0) {
        showErrorAndExit('Duplicate Email', 'This email is already registered. Please login.');
    }
    $checkEmail->close();

    // Step 2: Handle uploads
    $aadharPath = handleFileUpload('aadhar', true);
    $panPath = handleFileUpload('pan', true);
    $dlfPath = handleFileUpload('dl_front', true);
    $dlbPath = handleFileUpload('dl_back', true);

    // Step 3: Insert into DB
    $sql = "INSERT INTO partner_details 
    (phone, email, name, dob, address1, address2, address3, city, state, pincode, 
    AADHAR, PAN, DLF, DLB, bank_name, account_holder_name, bank_account_number, bank_ifsc, branch,
    total_order, todays_earning, partnerid,status) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        showErrorAndExit('Prepare Statement Failed', $conn->error);
    }
    $pen="Pending";
    $stmt->bind_param("sssssssssssssssssssddss",
        $phone, $email, $name, $dob, $address1, $address2, $address3, $city, $state, $pincode,
        $aadharPath, $panPath, $dlfPath, $dlbPath, $bank_name, $account_holder_name, $account_number, $ifsc_code, $branch,
        $total_order, $todays_earning, $partnerid,$pen
    );

    if ($stmt->execute()) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        Swal.fire({
          icon: 'success',
          title: 'Success!',
          text: 'Partner Registered Successfully. Your Partner ID: ".addslashes($partnerid)."',
          confirmButtonText: 'OK'
        }).then(() => {
          window.location.href = 'profilepic.php';
        });
        </script>";
        $_SESSION["userid"]=$partnerid;
    } else {
        showErrorAndExit('Execution Error', $stmt->error);
    }

    $stmt->close();
    $conn->close();
}
?>

