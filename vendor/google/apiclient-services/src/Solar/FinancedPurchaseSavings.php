<?php


namespace Google\Service\Solar;

class FinancedPurchaseSavings extends \Google\Model
{
  protected $annualLoanPaymentType = Money::class;
  protected $annualLoanPaymentDataType = '';
  
  public $loanInterestRate;
  protected $rebateValueType = Money::class;
  protected $rebateValueDataType = '';
  protected $savingsType = SavingsOverTime::class;
  protected $savingsDataType = '';

  
  public function setAnnualLoanPayment(Money $annualLoanPayment)
  {
    $this->annualLoanPayment = $annualLoanPayment;
  }
  
  public function getAnnualLoanPayment()
  {
    return $this->annualLoanPayment;
  }
  
  public function setLoanInterestRate($loanInterestRate)
  {
    $this->loanInterestRate = $loanInterestRate;
  }
  
  public function getLoanInterestRate()
  {
    return $this->loanInterestRate;
  }
  
  public function setRebateValue(Money $rebateValue)
  {
    $this->rebateValue = $rebateValue;
  }
  
  public function getRebateValue()
  {
    return $this->rebateValue;
  }
  
  public function setSavings(SavingsOverTime $savings)
  {
    $this->savings = $savings;
  }
  
  public function getSavings()
  {
    return $this->savings;
  }
}


class_alias(FinancedPurchaseSavings::class, 'Google_Service_Solar_FinancedPurchaseSavings');
