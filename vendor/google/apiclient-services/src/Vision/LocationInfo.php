<?php


namespace Google\Service\Vision;

class LocationInfo extends \Google\Model
{
  protected $latLngType = LatLng::class;
  protected $latLngDataType = '';

  
  public function setLatLng(LatLng $latLng)
  {
    $this->latLng = $latLng;
  }
  
  public function getLatLng()
  {
    return $this->latLng;
  }
}


class_alias(LocationInfo::class, 'Google_Service_Vision_LocationInfo');
