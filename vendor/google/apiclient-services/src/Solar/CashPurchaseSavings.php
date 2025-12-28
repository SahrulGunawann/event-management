<?php


namespace Google\Service\Solar;

class CashPurchaseSavings extends \Google\Model
{
  protected $outOfPocketCostType = Money::class;
  protected $outOfPocketCostDataType = '';
  
  public $paybackYears;
  protected $rebateValueType = Money::class;
  protected $rebateValueDataType = '';
  protected $savingsType = SavingsOverTime::class;
  protected $savingsDataType = '';
  protected $upfrontCostType = Money::class;
  protected $upfrontCostDataType = '';

  
  public function setOutOfPocketCost(Money $outOfPocketCost)
  {
    $this->outOfPocketCost = $outOfPocketCost;
  }
  
  public function getOutOfPocketCost()
  {
    return $this->outOfPocketCost;
  }
  
  public function setPaybackYears($paybackYears)
  {
    $this->paybackYears = $paybackYears;
  }
  
  public function getPaybackYears()
  {
    return $this->paybackYears;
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
  
  public function setUpfrontCost(Money $upfrontCost)
  {
    $this->upfrontCost = $upfrontCost;
  }
  
  public function getUpfrontCost()
  {
    return $this->upfrontCost;
  }
}


class_alias(CashPurchaseSavings::class, 'Google_Service_Solar_CashPurchaseSavings');
