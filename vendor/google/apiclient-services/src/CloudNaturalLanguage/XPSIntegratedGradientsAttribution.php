<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSIntegratedGradientsAttribution extends \Google\Model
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


class_alias(XPSIntegratedGradientsAttribution::class, 'Google_Service_CloudNaturalLanguage_XPSIntegratedGradientsAttribution');
