<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSXraiAttribution extends \Google\Model
{
  
  public $stepCount;

  
  public function setStepCount($stepCount)
  {
    $this->stepCount = $stepCount;
  }
  
  public function getStepCount()
  {
    return $this->stepCount;
  }
}


class_alias(XPSXraiAttribution::class, 'Google_Service_CloudNaturalLanguage_XPSXraiAttribution');
