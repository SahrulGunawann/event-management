<?php


namespace Google\Service\StreetViewPublish;

class LatLngBounds extends \Google\Model
{
  protected $northeastType = LatLng::class;
  protected $northeastDataType = '';
  protected $southwestType = LatLng::class;
  protected $southwestDataType = '';

  
  public function setNortheast(LatLng $northeast)
  {
    $this->northeast = $northeast;
  }
  
  public function getNortheast()
  {
    return $this->northeast;
  }
  
  public function setSouthwest(LatLng $southwest)
  {
    $this->southwest = $southwest;
  }
  
  public function getSouthwest()
  {
    return $this->southwest;
  }
}


class_alias(LatLngBounds::class, 'Google_Service_StreetViewPublish_LatLngBounds');
