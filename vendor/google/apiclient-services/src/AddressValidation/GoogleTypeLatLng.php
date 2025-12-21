<?php


namespace Google\Service\AddressValidation;

class GoogleTypeLatLng extends \Google\Model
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


class_alias(GoogleTypeLatLng::class, 'Google_Service_AddressValidation_GoogleTypeLatLng');
