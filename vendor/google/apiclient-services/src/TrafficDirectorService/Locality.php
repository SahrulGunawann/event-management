<?php


namespace Google\Service\TrafficDirectorService;

class Locality extends \Google\Model
{
  
  public $region;
  
  public $subZone;
  
  public $zone;

  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSubZone($subZone)
  {
    $this->subZone = $subZone;
  }
  
  public function getSubZone()
  {
    return $this->subZone;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(Locality::class, 'Google_Service_TrafficDirectorService_Locality');
