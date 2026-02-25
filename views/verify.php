<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación - AuthSystem</title>
    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/variables.css">
    <link rel="stylesheet" href="css/verify.css">
</head>
<body>

    <div class="verification-container">
        <div class="header">
            <i class='bx bx-time-five'></i>
            <h2>Verificación</h2>
        </div>
        
        <p class="subtitle">Hemos enviado un código a tu correo.</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <i class='bx bx-error'></i> <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <form action="index.php?action=do_verify" method="POST" id="verifyForm">
            <!-- Hidden Input for the Full Code -->
            <input type="hidden" id="full-code" name="code" required>

            <label style="display:block; margin-bottom: 0.5rem; font-size: 0.9rem; color: #94a3b8;">Código de 6 dígitos</label>
            
            <div class="otp-container">
                <input type="text" class="otp-digit" maxlength="1" autofocus>
                <input type="text" class="otp-digit" maxlength="1">
                <input type="text" class="otp-digit" maxlength="1">
                <input type="text" class="otp-digit" maxlength="1">
                <input type="text" class="otp-digit" maxlength="1">
                <input type="text" class="otp-digit" maxlength="1">
            </div>
            
            <button type="submit" class="verify-btn">
                Verificar <i class='bx bx-check'></i>
            </button>
        </form>

        <div class="resend">
            ¿No recibiste el código?
            <br>
            <a href="#">Reenviar código</a>
        </div>

        <div class="expiry">
            <i class='bx bx-timer'></i> El código expira en 5 minutos
        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('.otp-digit');
        const form = document.getElementById('verifyForm');
        const hiddenInput = document.getElementById('full-code');

        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                // If a number was entered, move to next input
                if (e.target.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
                updateHiddenInput();
            });

            input.addEventListener('keydown', (e) => {
                // If Backspace is pressed and field is empty, move to previous
                if (e.key === 'Backspace' && e.target.value === '' && index > 0) {
                    inputs[index - 1].focus();
                }
            });

            // Handle Paste Event
            input.addEventListener('paste', (e) => {
                const pasteData = e.clipboardData.getData('text');
                if (pasteData.length === 6 && /^\d+$/.test(pasteData)) {
                    inputs.forEach((input, i) => {
                        input.value = pasteData[i];
                    });
                    updateHiddenInput();
                    inputs[5].focus(); // Focus last input
                    e.preventDefault();
                }
            });
        });

        function updateHiddenInput() {
            let code = '';
            inputs.forEach(input => {
                code += input.value;
            });
            hiddenInput.value = code;
        }

        form.addEventListener('submit', (e) => {
            updateHiddenInput();
            if (hiddenInput.value.length < 6) {
                e.preventDefault();
                alert('Por favor ingresa el código completo de 6 dígitos.');
            }
        });
    </script>
</body>
</html>
