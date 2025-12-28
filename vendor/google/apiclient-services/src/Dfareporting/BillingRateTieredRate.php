<?php


namespace Google\Service\Dfareporting;

class BillingRateTieredRate extends \Google\Model
{
  
  public $highValue;
  
  public $lowValue;
  
  public $rateInMicros;

  
  public function setHighValue($highValue)
  {
    $this->highValue = $highValue;
  }
  
  public function getHighValue()
  {
    return $this->highValue;
  }
  
  public function setLowValue($lowValue)
  {
    $this->lowValue = $lowValue;
  }
  
  public function getLowValue()
  {
    return $this->lowValue;
  }
  
  public function setRateInMicros($rateInMicros)
  {
    $this->rateInMicros = $rateInMicros;
  }
  
  public function getRateInMicros()
  {
    return $this->rateInMicros;
  }
}


class_alias(BillingRateTieredRate::class, 'Google_Service_Dfareporting_BillingRateTieredRate');
