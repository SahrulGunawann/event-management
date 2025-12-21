<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class LocationMetadata extends \Google\Model
{
  protected $availableZonesType = ZoneMetadata::class;
  protected $availableZonesDataType = 'map';

  
  public function setAvailableZones($availableZones)
  {
    $this->availableZones = $availableZones;
  }
  
  public function getAvailableZones()
  {
    return $this->availableZones;
  }
}


class_alias(LocationMetadata::class, 'Google_Service_CloudMemorystoreforMemcached_LocationMetadata');
