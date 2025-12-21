<?php


namespace Google\Service\MyBusinessBusinessInformation;

class LatLng extends \Google\Model
{
  
  public $latitude;
  
  public $longitude;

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


class_alias(LatLng::class, 'Google_Service_MyBusinessBusinessInformation_LatLng');
