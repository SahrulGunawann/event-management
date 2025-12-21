<?php


namespace Google\Service\TagManager;

class RevertZoneResponse extends \Google\Model
{
  protected $zoneType = Zone::class;
  protected $zoneDataType = '';

  
  public function setZone(Zone $zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(RevertZoneResponse::class, 'Google_Service_TagManager_RevertZoneResponse');
