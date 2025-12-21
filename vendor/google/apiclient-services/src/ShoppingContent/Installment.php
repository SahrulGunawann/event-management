<?php


namespace Google\Service\ShoppingContent;

class Installment extends \Google\Model
{
  protected $amountType = Price::class;
  protected $amountDataType = '';
  
  public $creditType;
  protected $downpaymentType = Price::class;
  protected $downpaymentDataType = '';
  
  public $months;

  
  public function setAmount(Price $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setCreditType($creditType)
  {
    $this->creditType = $creditType;
  }
  
  public function getCreditType()
  {
    return $this->creditType;
  }
  
  public function setDownpayment(Price $downpayment)
  {
    $this->downpayment = $downpayment;
  }
  
  public function getDownpayment()
  {
    return $this->downpayment;
  }
  
  public function setMonths($months)
  {
    $this->months = $months;
  }
  
  public function getMonths()
  {
    return $this->months;
  }
}


class_alias(Installment::class, 'Google_Service_ShoppingContent_Installment');
