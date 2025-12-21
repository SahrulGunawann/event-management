<?php


namespace Google\Service\Books;

class Geolayerdata extends \Google\Model
{
  protected $commonType = GeolayerdataCommon::class;
  protected $commonDataType = '';
  protected $geoType = GeolayerdataGeo::class;
  protected $geoDataType = '';
  
  public $kind;

  
  public function setCommon(GeolayerdataCommon $common)
  {
    $this->common = $common;
  }
  
  public function getCommon()
  {
    return $this->common;
  }
  
  public function setGeo(GeolayerdataGeo $geo)
  {
    $this->geo = $geo;
  }
  
  public function getGeo()
  {
    return $this->geo;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(Geolayerdata::class, 'Google_Service_Books_Geolayerdata');
