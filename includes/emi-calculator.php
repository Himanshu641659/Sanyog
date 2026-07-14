<!-- EMI Calculator Section -->
<section id="calculator" class="bg-[#242427] py-16 md:py-24 rounded-[75px] my-12">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-[123px]">
    <div class="mb-8">
      <h3 class="text-3xl md:text-[32px] font-bold text-white mb-2 font-['Hanken_Grotesk']">
        EMI Calculator
      </h3>
      <p class="text-white/80 font-['Hanken_Grotesk']">
        Calculate your monthly repayment amount
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <!-- Calculator Controls -->
      <div class="space-y-8">
        <!-- Loan Amount -->
        <div class="space-y-4">
          <div class="flex justify-between items-center text-white">
            <span class="font-['Hanken_Grotesk']">₹ Loan Amount</span>
            <span class="font-bold text-xl font-['Hanken_Grotesk','Noto_Sans']" id="loanAmountDisplay">₹5,00,000</span>
          </div>
          <input
            type="range"
            id="loanAmount"
            min="50000"
            max="5000000"
            step="10000"
            value="500000"
            class="w-full h-2 bg-[#3a3a3d] rounded-lg appearance-none cursor-pointer slider"
          />
          <div class="flex justify-between text-sm text-white/40 font-['Hanken_Grotesk','Noto_Sans']">
            <span>₹50K</span>
            <span>₹5 Cr</span>
          </div>
        </div>

        <!-- Interest Rate -->
        <div class="space-y-4">
          <div class="flex justify-between items-center text-white">
            <span class="font-['Hanken_Grotesk']">% Interest Rate (p.a.)</span>
            <span class="font-bold text-xl font-['Hanken_Grotesk','Noto_Sans']" id="interestRateDisplay">8.5%</span>
          </div>
          <input
            type="range"
            id="interestRate"
            min="1"
            max="30"
            step="0.1"
            value="8.5"
            class="w-full h-2 bg-[#3a3a3d] rounded-lg appearance-none cursor-pointer slider"
          />
          <div class="flex justify-between text-sm text-white/40 font-['Hanken_Grotesk']">
            <span>1%</span>
            <span>30%</span>
          </div>
        </div>

        <!-- Loan Tenure -->
        <div class="space-y-4">
          <div class="flex justify-between items-center text-white">
            <span class="font-['Hanken_Grotesk']">Loan Tenure</span>
            <span class="font-bold text-xl font-['Hanken_Grotesk']" id="tenureDisplay">24 Months</span>
          </div>
          <input
            type="range"
            id="tenure"
            min="6"
            max="360"
            step="1"
            value="24"
            class="w-full h-2 bg-[#3a3a3d] rounded-lg appearance-none cursor-pointer slider"
          />
          <div class="flex justify-between text-sm text-white/40 font-['Hanken_Grotesk']">
            <span>6 Months</span>
            <span>30 Years</span>
          </div>
        </div>
      </div>

      <!-- Results Card -->
      <div class="bg-white rounded-[62px] p-8 md:p-12 space-y-6">
        <div>
          <p class="text-[#707280] text-base mb-2 font-['Hanken_Grotesk']">Monthly EMI</p>
          <p class="text-[#1b191e] text-4xl font-bold font-['Hanken_Grotesk','Noto_Sans']" id="emiDisplay">₹22,728</p>
          <p class="text-[#707280] text-sm mt-2 font-['Hanken_Grotesk']">Fixed Monthly repayment</p>
        </div>

        <div class="space-y-4">
          <div class="bg-[#f5f6f7] border border-[#d9d9d9] rounded-2xl px-6 py-4 flex justify-between items-center">
            <span class="text-[#707280] font-['Hanken_Grotesk']">Principal Amount</span>
            <span class="font-bold text-[#707280] font-['Hanken_Grotesk','Noto_Sans']" id="principalDisplay">₹5,00,000</span>
          </div>

          <div class="bg-[#fff7db] border border-[rgba(146,64,14,0.36)] rounded-2xl px-6 py-4 flex justify-between items-center">
            <span class="text-[#92400e] font-['Hanken_Grotesk']">Total Interest</span>
            <span class="font-bold text-[#92400e] font-['Hanken_Grotesk','Noto_Sans']" id="interestDisplay">₹45,468</span>
          </div>

          <div class="bg-[#d5fae7] border border-[#2ec988] rounded-2xl px-6 py-4 flex justify-between items-center">
            <span class="text-[#0b7448] font-['Hanken_Grotesk']">Total Amount</span>
            <span class="font-bold text-[#0b7448] font-['Hanken_Grotesk','Noto_Sans']" id="totalAmountDisplay">₹5,45,468</span>
          </div>
        </div>

        <button class="w-full btn-blue px-8 py-3 rounded-xl shadow-md hover:shadow-lg transition-all text-xl font-['Hanken_Grotesk']">
          Apply for Loan Now
        </button>
      </div>
    </div>
  </div>
</section>
