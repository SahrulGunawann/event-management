<?php


namespace Google\Service\MyBusinessPlaceActions;

class MinimumFee extends \Google\Model
{
  protected $baseFeeAmountType = Money::class;
  protected $baseFeeAmountDataType = '';

  
  public function setBaseFeeAmount(Money $baseFeeAmount)
  {
    $this->baseFeeAmount = $baseFeeAmount;
  }
  
  public function getBaseFeeAmount()
  {
    return $this->baseFeeAmount;
  }
}


class_alias(MinimumFee::class, 'Google_Service_MyBusinessPlaceActions_MinimumFee');
