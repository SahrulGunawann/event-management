<?php


namespace Google\Service\AndroidPublisher;

class DeviceTierSet extends \Google\Collection
{
  protected $collection_key = 'deviceTiers';
  protected $deviceTiersType = DeviceTier::class;
  protected $deviceTiersDataType = 'array';

  
  public function setDeviceTiers($deviceTiers)
  {
    $this->deviceTiers = $deviceTiers;
  }
  
  public function getDeviceTiers()
  {
    return $this->deviceTiers;
  }
}


class_alias(DeviceTierSet::class, 'Google_Service_AndroidPublisher_DeviceTierSet');
