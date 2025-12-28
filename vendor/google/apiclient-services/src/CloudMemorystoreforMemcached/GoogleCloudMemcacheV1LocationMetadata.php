<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class GoogleCloudMemcacheV1LocationMetadata extends \Google\Model
{
  protected $availableZonesType = GoogleCloudMemcacheV1ZoneMetadata::class;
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


class_alias(GoogleCloudMemcacheV1LocationMetadata::class, 'Google_Service_CloudMemorystoreforMemcached_GoogleCloudMemcacheV1LocationMetadata');
