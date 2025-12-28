<?php


namespace Google\Service\AirQuality;

class AdditionalInfo extends \Google\Model
{
  
  public $effects;
  
  public $sources;

  
  public function setEffects($effects)
  {
    $this->effects = $effects;
  }
  
  public function getEffects()
  {
    return $this->effects;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(AdditionalInfo::class, 'Google_Service_AirQuality_AdditionalInfo');
