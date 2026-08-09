<?php
/**
 * dashboard.php
 * ---------------------------------------------------------
 * CryptoGen - Protected Dashboard
 * ---------------------------------------------------------
 * Only accessible to logged-in users. Contains the two
 * cryptography tools: Caesar Cipher and Playfair Cipher.
 * All cipher math happens client-side in script.js;
 * this page just needs to guard access and show the user's info.
 * ---------------------------------------------------------
 */

session_start();

// ----- Route guard: bounce unauthenticated visitors to login -----
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Escape session data before printing it into HTML
$fullname = htmlspecialchars($_SESSION['fullname'], ENT_QUOTES, 'UTF-8');
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CryptoGen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- ===================== NAVIGATION BAR ===================== -->
    <nav class="navbar">
        <div class="nav-brand">
            <span class="brand-icon">🔐</span> CryptoGen
        </div>
        <div class="nav-links">
            <a href="#caesar" class="nav-link tab-link active" data-tab="caesar">Caesar Cipher</a>
            <a href="#playfair" class="nav-link tab-link" data-tab="playfair">Playfair Cipher</a>
        </div>
        <div class="nav-user">
            <span class="nav-username">👤 <?php echo $username; ?></span>
            <a href="logout.php" class="btn btn-logout">Logout</a>
        </div>
    </nav>

    <main class="dashboard-container">

        <div class="welcome-banner">
            <h2>Welcome, <?php echo $fullname; ?> 👋</h2>
            <p>Choose a cipher tool below and start encrypting or decrypting messages.</p>
        </div>

        <!-- ===================== CAESAR CIPHER TAB ===================== -->
        <section id="caesar" class="tab-content active">
            <div class="card">
                <h3 class="card-title">🔡 Caesar Cipher</h3>
                <p class="card-desc">
                    Shifts every letter of the alphabet by a fixed number of positions.
                    Spaces, numbers, and punctuation are left unchanged.
                </p>

                <div id="caesar-error" class="alert alert-error hidden"></div>

                <div class="form-group">
                    <label for="caesar-text">Plaintext</label>
                    <textarea id="caesar-text" rows="4" placeholder="Type your message here..."></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group form-group-small">
                        <label for="caesar-shift">Shift Value (0-9)</label>
                        <input type="number" id="caesar-shift" min="0" max="9" value="3">
                    </div>
                </div>

                <div class="button-row">
                    <button id="caesar-encrypt" class="btn btn-primary">Encrypt</button>
                    <button id="caesar-decrypt" class="btn btn-secondary">Decrypt</button>
                    <button id="caesar-clear" class="btn btn-outline">Clear</button>
                </div>

                <div class="form-group">
                    <label for="caesar-result">Result</label>
                    <textarea id="caesar-result" rows="4" readonly placeholder="Result will appear here..."></textarea>
                </div>
                <button id="caesar-copy" class="btn btn-outline btn-small">📋 Copy Result</button>

                <div class="alphabet-table-wrapper">
                    <h4>Generated Caesar Alphabet Table</h4>
                    <div id="caesar-table" class="alphabet-table"></div>
                </div>
            </div>
        </section>

        <!-- ===================== PLAYFAIR CIPHER TAB ===================== -->
        <section id="playfair" class="tab-content">
            <div class="card">
                <h3 class="card-title">🔠 Playfair Cipher</h3>
                <p class="card-desc">
                    Encrypts pairs (digraphs) of letters using a 5×5 key square.
                    Only letters A-Z are supported (I and J share one cell).
                </p>

                <div id="playfair-error" class="alert alert-error hidden"></div>

                <div class="form-group">
                    <label for="playfair-key">Keyword</label>
                    <input type="text" id="playfair-key" placeholder="e.g. MONARCHY">
                </div>

                <div class="form-group">
                    <label for="playfair-text">Plaintext</label>
                    <textarea id="playfair-text" rows="4" placeholder="Type your message here..."></textarea>
                </div>

                <div class="button-row">
                    <button id="playfair-encrypt" class="btn btn-primary">Encrypt</button>
                    <button id="playfair-decrypt" class="btn btn-secondary">Decrypt</button>
                    <button id="playfair-clear" class="btn btn-outline">Clear</button>
                </div>

                <div class="form-group">
                    <label>Prepared Letter Pairs</label>
                    <div id="playfair-pairs" class="pairs-display">—</div>
                </div>

                <div class="form-group">
                    <label for="playfair-result">Result</label>
                    <textarea id="playfair-result" rows="4" readonly placeholder="Result will appear here..."></textarea>
                </div>
                <button id="playfair-copy" class="btn btn-outline btn-small">📋 Copy Result</button>

                <div id="playfair-note" class="alert alert-info hidden">
                    ℹ️ Note: Filler letters ("X") inserted during encryption to separate
                    duplicate letters or complete an odd-length pair may still appear in
                    the decrypted text. This is a normal and expected property of the
                    Playfair cipher, not an error.
                </div>

                <div class="alphabet-table-wrapper">
                    <h4>Generated 5×5 Playfair Key Table</h4>
                    <div id="playfair-table" class="playfair-table"></div>
                </div>
            </div>
        </section>

    </main>

    <footer class="footer">
        <p>CryptoGen &mdash; BSIT Cryptography Generator Student Project</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>