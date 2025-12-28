<?php


namespace Google\Service\AlertCenter;

class PredefinedDetectorInfo extends \Google\Model
{
  
  public $detectorName;

  
  public function setDetectorName($detectorName)
  {
    $this->detectorName = $detectorName;
  }
  
  public function getDetectorName()
  {
    return $this->detectorName;
  }
}


class_alias(PredefinedDetectorInfo::class, 'Google_Service_AlertCenter_PredefinedDetectorInfo');
