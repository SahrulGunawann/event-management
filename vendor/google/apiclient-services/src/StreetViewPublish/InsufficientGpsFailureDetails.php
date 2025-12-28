<?php


namespace Google\Service\StreetViewPublish;

class InsufficientGpsFailureDetails extends \Google\Model
{
  
  public $gpsPointsFound;

  
  public function setGpsPointsFound($gpsPointsFound)
  {
    $this->gpsPointsFound = $gpsPointsFound;
  }
  
  public function getGpsPointsFound()
  {
    return $this->gpsPointsFound;
  }
}


class_alias(InsufficientGpsFailureDetails::class, 'Google_Service_StreetViewPublish_InsufficientGpsFailureDetails');
