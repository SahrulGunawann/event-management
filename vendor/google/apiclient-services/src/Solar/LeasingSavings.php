<?php


namespace Google\Service\Solar;

class LeasingSavings extends \Google\Model
{
  protected $annualLeasingCostType = Money::class;
  protected $annualLeasingCostDataType = '';
  
  public $leasesAllowed;
  
  public $leasesSupported;
  protected $savingsType = SavingsOverTime::class;
  protected $savingsDataType = '';

  
  public function setAnnualLeasingCost(Money $annualLeasingCost)
  {
    $this->annualLeasingCost = $annualLeasingCost;
  }
  
  public function getAnnualLeasingCost()
  {
    return $this->annualLeasingCost;
  }
  
  public function setLeasesAllowed($leasesAllowed)
  {
    $this->leasesAllowed = $leasesAllowed;
  }
  
  public function getLeasesAllowed()
  {
    return $this->leasesAllowed;
  }
  
  public function setLeasesSupported($leasesSupported)
  {
    $this->leasesSupported = $leasesSupported;
  }
  
  public function getLeasesSupported()
  {
    return $this->leasesSupported;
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


class_alias(LeasingSavings::class, 'Google_Service_Solar_LeasingSavings');
