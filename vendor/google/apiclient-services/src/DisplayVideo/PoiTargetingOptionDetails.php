<?php


namespace Google\Service\DisplayVideo;

class PoiTargetingOptionDetails extends \Google\Model
{
  
  public $displayName;
  
  public $latitude;
  
  public $longitude;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  public function setLatitude($latitude)
  {
    $this->latitude = $latitude;
  }
  public function getLatitude()
  {
    return $this->latitude;
  }
  public function setLongitude($longitude)
  {
    $this->longitude = $longitude;
  }
  public function getLongitude()
  {
    return $this->longitude;
  }
}


class_alias(PoiTargetingOptionDetails::class, 'Google_Service_DisplayVideo_PoiTargetingOptionDetails');
