const otpInputs = document.querySelectorAll('.otp-field');

otpInputs.forEach((input, index) => {
  input.addEventListener('input', (e) => {
      input.value = input.value.replace(/[^0-9]/g, '');
      if (input.value.length === 1 && index < otpInputs.length - 1) {
        otpInputs[index + 1].focus();
      }
  });

  input.addEventListener('keydown', (e) => {
    if (e.key === 'Backspace') {
      if (input.value.length === 0 && index > 0) {
        otpInputs[index - 1].focus();
      }
    } else if (e.key === 'ArrowRight' && index < otpInputs.length - 1) {
      otpInputs[index + 1].focus();
    } else if (e.key === 'ArrowLeft' && index > 0) {
      otpInputs[index - 1].focus();
    }
  });
});

let timeLeft = 30;
let timerInterval;
const countdownElement = document.getElementById('countdown');
const timerTextElement = document.getElementById('timer-text');
const resendLink = document.getElementById('resend-link');

function startTimer() {
    timeLeft = 30;
    timerTextElement.style.display = 'inline';
    resendLink.style.display = 'none';
    countdownElement.textContent = timeLeft;

    timerInterval = setInterval(() => {
        timeLeft--;
        countdownElement.textContent = timeLeft;
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            timerTextElement.style.display = 'none';
            resendLink.style.display = 'inline';
        }
    }, 1000);
}

window.onload = startTimer;

function resendOTP(event) {
    event.preventDefault();
    resendLink.style.pointerEvents = 'none';
    resendLink.textContent = "Sending...";

    let formData = new FormData();
    formData.append('resend', 'true');

    fetch('send_otp.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        if(data.trim() === "success") {
            alert('A fresh 6-digit OTP has been resent to your email!');
            resendLink.textContent = "[Resent otp]";
            resendLink.style.pointerEvents = 'auto';
            otpInputs.forEach(input => input.value = '');
            otpInputs[0].focus();
            startTimer();
        } else {
            alert('Failed to send OTP. Please try again.');
            resendLink.textContent = "[Resent otp]";
            resendLink.style.pointerEvents = 'auto';
        }
    })
    .catch(error => {
        alert('Server connection error.');
    });
}