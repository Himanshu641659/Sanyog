// EMI Calculator - Vanilla JavaScript
document.addEventListener('DOMContentLoaded', function () {
  const loanAmountSlider = document.getElementById('loanAmount');
  const interestRateSlider = document.getElementById('interestRate');
  const tenureSlider = document.getElementById('tenure');

  const loanAmountDisplay = document.getElementById('loanAmountDisplay');
  const interestRateDisplay = document.getElementById('interestRateDisplay');
  const tenureDisplay = document.getElementById('tenureDisplay');
  const emiDisplay = document.getElementById('emiDisplay');
  const principalDisplay = document.getElementById('principalDisplay');
  const interestDisplay = document.getElementById('interestDisplay');
  const totalAmountDisplay = document.getElementById('totalAmountDisplay');

  function formatINR(num) {
    return '₹' + num.toLocaleString('en-IN');
  }

  function calculateEMI() {
    const loanAmount = parseInt(loanAmountSlider.value);
    const interestRate = parseFloat(interestRateSlider.value);
    const tenure = parseInt(tenureSlider.value);

    const monthlyRate = interestRate / 12 / 100;
    const emi = Math.round(
      (loanAmount * monthlyRate * Math.pow(1 + monthlyRate, tenure)) /
      (Math.pow(1 + monthlyRate, tenure) - 1)
    );
    const totalAmount = emi * tenure;
    const totalInterest = totalAmount - loanAmount;

    // Update displays
    loanAmountDisplay.textContent = formatINR(loanAmount);
    interestRateDisplay.textContent = interestRate + '%';
    tenureDisplay.textContent = tenure + ' Months';
    emiDisplay.textContent = formatINR(emi);
    principalDisplay.textContent = formatINR(loanAmount);
    interestDisplay.textContent = formatINR(totalInterest);
    totalAmountDisplay.textContent = formatINR(totalAmount);
  }

  // Attach event listeners
  loanAmountSlider.addEventListener('input', calculateEMI);
  interestRateSlider.addEventListener('input', calculateEMI);
  tenureSlider.addEventListener('input', calculateEMI);

  // Initial calculation
  calculateEMI();
});
