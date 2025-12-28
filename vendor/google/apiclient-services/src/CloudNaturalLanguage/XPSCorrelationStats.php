<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSCorrelationStats extends \Google\Model
{
  
  public $cramersV;

  public function setCramersV($cramersV)
  {
    $this->cramersV = $cramersV;
  }
  public function getCramersV()
  {
    return $this->cramersV;
  }
}


class_alias(XPSCorrelationStats::class, 'Google_Service_CloudNaturalLanguage_XPSCorrelationStats');
