<?php


namespace Google\Service\Books;

class GeolayerdataGeoViewport extends \Google\Model
{
  protected $hiType = GeolayerdataGeoViewportHi::class;
  protected $hiDataType = '';
  protected $loType = GeolayerdataGeoViewportLo::class;
  protected $loDataType = '';

  
  public function setHi(GeolayerdataGeoViewportHi $hi)
  {
    $this->hi = $hi;
  }
  
  public function getHi()
  {
    return $this->hi;
  }
  
  public function setLo(GeolayerdataGeoViewportLo $lo)
  {
    $this->lo = $lo;
  }
  
  public function getLo()
  {
    return $this->lo;
  }
}


class_alias(GeolayerdataGeoViewport::class, 'Google_Service_Books_GeolayerdataGeoViewport');
