<?php


namespace Google\Service\Adsense;

class AdUnitAdCode extends \Google\Model
{
  
  public $adCode;

  
  public function setAdCode($adCode)
  {
    $this->adCode = $adCode;
  }
  
  public function getAdCode()
  {
    return $this->adCode;
  }
}


class_alias(AdUnitAdCode::class, 'Google_Service_Adsense_AdUnitAdCode');
