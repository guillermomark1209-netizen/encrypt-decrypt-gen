/**
 * script.js
 * ---------------------------------------------------------
 * CryptoGen - Client-side Cryptography Logic
 * ---------------------------------------------------------
 * Contains:
 *  - Tab switching between Caesar and Playfair sections
 *  - Caesar Cipher: alphabet table generation, encrypt/decrypt
 *  - Playfair Cipher: key square generation, text prep, encrypt/decrypt
 *  - Small UI helpers: clear, copy, error display
 *
 * No authentication logic lives here. Login/registration/session
 * handling is done entirely in PHP on the server, as required.
 * ---------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', function () {

    /* ============================================================
       TAB SWITCHING (Caesar <-> Playfair)
    ============================================================ */
    const tabLinks = document.querySelectorAll('.tab-link');
    const tabContents = document.querySelectorAll('.tab-content');

    tabLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = link.getAttribute('data-tab');

            tabLinks.forEach(function (l) { l.classList.remove('active'); });
            tabContents.forEach(function (c) { c.classList.remove('active'); });

            link.classList.add('active');
            document.getElementById(targetId).classList.add('active');
        });
    });

    /* ============================================================
       SHARED HELPERS
    ============================================================ */

    function showError(elementId, message) {
        const el = document.getElementById(elementId);
        el.textContent = message;
        el.classList.remove('hidden');
    }

    function hideError(elementId) {
        const el = document.getElementById(elementId);
        el.textContent = '';
        el.classList.add('hidden');
    }

    function copyToClipboard(text, buttonEl) {
        if (!text) return;
        navigator.clipboard.writeText(text).then(function () {
            const original = buttonEl.textContent;
            buttonEl.textContent = '✅ Copied!';
            setTimeout(function () { buttonEl.textContent = original; }, 1500);
        }).catch(function () {
            alert('Could not copy automatically. Please copy manually.');
        });
    }

    /* ============================================================
       CAESAR CIPHER
    ============================================================ */

    const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    /**
     * Renders the shifted alphabet table for a given shift value.
     */
    function renderCaesarTable(shift) {
        const container = document.getElementById('caesar-table');
        container.innerHTML = '';

        const originalRow = document.createElement('div');
        originalRow.className = 'table-row';
        const shiftedRow = document.createElement('div');
        shiftedRow.className = 'table-row';

        for (let i = 0; i < ALPHABET.length; i++) {
            const originalCell = document.createElement('span');
            originalCell.className = 'table-cell';
            originalCell.textContent = ALPHABET[i];
            originalRow.appendChild(originalCell);

            const shiftedIndex = (i + shift) % 26;
            const shiftedCell = document.createElement('span');
            shiftedCell.className = 'table-cell shifted';
            shiftedCell.textContent = ALPHABET[shiftedIndex];
            shiftedRow.appendChild(shiftedCell);
        }

        container.appendChild(originalRow);
        container.appendChild(shiftedRow);
    }

    /**
     * Shifts a single alphabetic character by `shift` positions.
     * Preserves case. Non-letters are returned unchanged by the caller.
     */
    function shiftChar(char, shift) {
        const isUpper = char === char.toUpperCase();
        const upperChar = char.toUpperCase();
        const index = ALPHABET.indexOf(upperChar);
        if (index === -1) return char; // not a letter, safety fallback

        const newIndex = ((index + shift) % 26 + 26) % 26; // handle negative shifts safely
        const newChar = ALPHABET[newIndex];
        return isUpper ? newChar : newChar.toLowerCase();
    }

    /**
     * Applies the Caesar cipher to a whole string.
     * direction: 1 for encrypt, -1 for decrypt.
     * Spaces, numbers, and punctuation pass through unchanged.
     */
    function caesarTransform(text, shift, direction) {
        let result = '';
        for (let i = 0; i < text.length; i++) {
            const ch = text[i];
            if (/[a-zA-Z]/.test(ch)) {
                result += shiftChar(ch, direction * shift);
            } else {
                result += ch; // preserve spaces, digits, punctuation
            }
        }
        return result;
    }

    function getValidatedShift() {
        const shiftInput = document.getElementById('caesar-shift');
        const shift = parseInt(shiftInput.value, 10);
        if (isNaN(shift) || shift < 0 || shift > 9) {
            showError('caesar-error', 'Please enter a shift value between 0 and 9.');
            return null;
        }
        return shift;
    }

    function runCaesar(direction) {
        hideError('caesar-error');
        const text = document.getElementById('caesar-text').value;

        if (text.trim() === '') {
            showError('caesar-error', 'Please enter some text first.');
            return;
        }

        const shift = getValidatedShift();
        if (shift === null) return;

        renderCaesarTable(shift);
        const result = caesarTransform(text, shift, direction);
        document.getElementById('caesar-result').value = result;
    }

    document.getElementById('caesar-encrypt').addEventListener('click', function () {
        runCaesar(1);
    });

    document.getElementById('caesar-decrypt').addEventListener('click', function () {
        runCaesar(-1);
    });

    document.getElementById('caesar-clear').addEventListener('click', function () {
        document.getElementById('caesar-text').value = '';
        document.getElementById('caesar-result').value = '';
        hideError('caesar-error');
    });

    document.getElementById('caesar-copy').addEventListener('click', function () {
        const result = document.getElementById('caesar-result').value;
        copyToClipboard(result, this);
    });

    // Render the default shift=3 table on page load
    renderCaesarTable(3);

    /* ============================================================
       PLAYFAIR CIPHER
    ============================================================ */

    /**
     * Builds the 5x5 Playfair key square from a keyword.
     * I and J share a single cell (represented as I in the table).
     * Returns a flat array of 25 letters, row-major order.
     */
    function buildPlayfairSquare(key) {
        const cleanedKey = key.toUpperCase().replace(/J/g, 'I').replace(/[^A-Z]/g, '');
        const usedLetters = new Set();
        const square = [];

        for (const ch of cleanedKey) {
            if (!usedLetters.has(ch)) {
                usedLetters.add(ch);
                square.push(ch);
            }
        }

        for (const ch of ALPHABET) {
            if (ch === 'J') continue; // J is merged into I
            if (!usedLetters.has(ch)) {
                usedLetters.add(ch);
                square.push(ch);
            }
        }

        return square; // 25 letters
    }

    function renderPlayfairTable(square) {
        const container = document.getElementById('playfair-table');
        container.innerHTML = '';

        for (let row = 0; row < 5; row++) {
            const rowEl = document.createElement('div');
            rowEl.className = 'table-row';
            for (let col = 0; col < 5; col++) {
                const letter = square[row * 5 + col];
                const cell = document.createElement('span');
                cell.className = 'table-cell';
                cell.textContent = (letter === 'I') ? 'I/J' : letter;
                rowEl.appendChild(cell);
            }
            container.appendChild(rowEl);
        }
    }

    /**
     * Prepares raw plaintext into Playfair-ready digraphs (pairs).
     * - Uppercases everything
     * - Converts J -> I
     * - Strips non-letters
     * - Splits into pairs, inserting X between duplicate letters
     *   and appending X if the final pair is a single letter.
     * Returns an array of 2-character strings.
     */
    function preparePlayfairText(text) {
        let cleaned = text.toUpperCase().replace(/J/g, 'I').replace(/[^A-Z]/g, '');
        const pairs = [];
        let i = 0;

        while (i < cleaned.length) {
            const first = cleaned[i];
            let second = cleaned[i + 1];

            if (second === undefined) {
                // Odd one out at the very end
                pairs.push(first + 'X');
                i += 1;
            } else if (first === second) {
                // Duplicate letters must be separated by a filler X
                pairs.push(first + 'X');
                i += 1;
            } else {
                pairs.push(first + second);
                i += 2;
            }
        }

        return pairs;
    }

    /**
     * Finds the [row, col] position of a letter in the 5x5 square.
     */
    function findPosition(square, letter) {
        const index = square.indexOf(letter);
        return [Math.floor(index / 5), index % 5];
    }

    /**
     * Encrypts or decrypts a single pair of letters using the
     * standard Playfair rules.
     * direction: 1 for encrypt (shift right/down), -1 for decrypt (shift left/up).
     */
    function transformPair(square, pair, direction) {
        const a = pair[0];
        const b = pair[1];
        const [rowA, colA] = findPosition(square, a);
        const [rowB, colB] = findPosition(square, b);

        let newA, newB;

        if (rowA === rowB) {
            // Same row: shift columns
            const newColA = (colA + direction + 5) % 5;
            const newColB = (colB + direction + 5) % 5;
            newA = square[rowA * 5 + newColA];
            newB = square[rowB * 5 + newColB];
        } else if (colA === colB) {
            // Same column: shift rows
            const newRowA = (rowA + direction + 5) % 5;
            const newRowB = (rowB + direction + 5) % 5;
            newA = square[newRowA * 5 + colA];
            newB = square[newRowB * 5 + colB];
        } else {
            // Rectangle: swap columns, keep own row
            newA = square[rowA * 5 + colB];
            newB = square[rowB * 5 + colA];
        }

        return newA + newB;
    }

    function playfairTransform(pairs, square, direction) {
        return pairs.map(function (pair) {
            return transformPair(square, pair, direction);
        }).join('');
    }

    function renderPairs(pairs) {
        const el = document.getElementById('playfair-pairs');
        el.textContent = pairs.length ? pairs.join(' | ') : '—';
    }

    function runPlayfair(direction) {
        hideError('playfair-error');
        document.getElementById('playfair-note').classList.add('hidden');

        const key = document.getElementById('playfair-key').value.trim();
        const text = document.getElementById('playfair-text').value.trim();

        if (key === '') {
            showError('playfair-error', 'Please enter a Keyword');
            return;
        }

        if (!/[a-zA-Z]/.test(key)) {
            showError('playfair-error', 'The secret key must contain at least one letter.');
            return;
        }

        if (text === '') {
            showError('playfair-error', 'Please enter some text first.');
            return;
        }

        if (!/[a-zA-Z]/.test(text)) {
            showError('playfair-error', 'Please enter text that contains at least one letter.');
            return;
        }

        const square = buildPlayfairSquare(key);
        renderPlayfairTable(square);

        const pairs = preparePlayfairText(text);
        renderPairs(pairs);

        const result = playfairTransform(pairs, square, direction);
        document.getElementById('playfair-result').value = result;

        if (direction === -1) {
            document.getElementById('playfair-note').classList.remove('hidden');
        }
    }

    document.getElementById('playfair-encrypt').addEventListener('click', function () {
        runPlayfair(1);
    });

    document.getElementById('playfair-decrypt').addEventListener('click', function () {
        runPlayfair(-1);
    });

    document.getElementById('playfair-clear').addEventListener('click', function () {
        document.getElementById('playfair-key').value = '';
        document.getElementById('playfair-text').value = '';
        document.getElementById('playfair-result').value = '';
        document.getElementById('playfair-pairs').textContent = '—';
        document.getElementById('playfair-table').innerHTML = '';
        document.getElementById('playfair-note').classList.add('hidden');
        hideError('playfair-error');
    });

    document.getElementById('playfair-copy').addEventListener('click', function () {
        const result = document.getElementById('playfair-result').value;
        copyToClipboard(result, this);
    });

});