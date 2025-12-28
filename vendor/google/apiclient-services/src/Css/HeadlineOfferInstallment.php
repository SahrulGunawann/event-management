<?php


namespace Google\Service\Css;

class HeadlineOfferInstallment extends \Google\Model
{
  protected $amountType = Price::class;
  protected $amountDataType = '';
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


class_alias(HeadlineOfferInstallment::class, 'Google_Service_Css_HeadlineOfferInstallment');
