<?php


namespace Google\Service\MyBusinessPlaceActions;

class FixedFee extends \Google\Model
{
  protected $amountType = Money::class;
  protected $amountDataType = '';

  
  public function setAmount(Money $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
}


class_alias(FixedFee::class, 'Google_Service_MyBusinessPlaceActions_FixedFee');
