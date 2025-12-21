<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI;

class BillInfo extends \Google\Model
{
  protected $baseFeeType = Money::class;
  protected $baseFeeDataType = '';
  protected $eventFeeType = Money::class;
  protected $eventFeeDataType = '';
  protected $priceProtectionCreditType = Money::class;
  protected $priceProtectionCreditDataType = '';
  protected $totalType = Money::class;
  protected $totalDataType = '';

  
  public function setBaseFee(Money $baseFee)
  {
    $this->baseFee = $baseFee;
  }
  
  public function getBaseFee()
  {
    return $this->baseFee;
  }
  
  public function setEventFee(Money $eventFee)
  {
    $this->eventFee = $eventFee;
  }
  
  public function getEventFee()
  {
    return $this->eventFee;
  }
  
  public function setPriceProtectionCredit(Money $priceProtectionCredit)
  {
    $this->priceProtectionCredit = $priceProtectionCredit;
  }
  
  public function getPriceProtectionCredit()
  {
    return $this->priceProtectionCredit;
  }
  
  public function setTotal(Money $total)
  {
    $this->total = $total;
  }
  
  public function getTotal()
  {
    return $this->total;
  }
}


class_alias(BillInfo::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_BillInfo');
