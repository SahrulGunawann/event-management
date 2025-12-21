<?php


namespace Google\Service\CloudRedis;

class GoogleCloudRedisV1LocationMetadata extends \Google\Model
{
  protected $availableZonesType = GoogleCloudRedisV1ZoneMetadata::class;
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


class_alias(GoogleCloudRedisV1LocationMetadata::class, 'Google_Service_CloudRedis_GoogleCloudRedisV1LocationMetadata');
