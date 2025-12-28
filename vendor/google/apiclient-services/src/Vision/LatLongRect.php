<?php


namespace Google\Service\Vision;

class LatLongRect extends \Google\Model
{
  protected $maxLatLngType = LatLng::class;
  protected $maxLatLngDataType = '';
  protected $minLatLngType = LatLng::class;
  protected $minLatLngDataType = '';

  
  public function setMaxLatLng(LatLng $maxLatLng)
  {
    $this->maxLatLng = $maxLatLng;
  }
  
  public function getMaxLatLng()
  {
    return $this->maxLatLng;
  }
  
  public function setMinLatLng(LatLng $minLatLng)
  {
    $this->minLatLng = $minLatLng;
  }
  
  public function getMinLatLng()
  {
    return $this->minLatLng;
  }
}


class_alias(LatLongRect::class, 'Google_Service_Vision_LatLongRect');
