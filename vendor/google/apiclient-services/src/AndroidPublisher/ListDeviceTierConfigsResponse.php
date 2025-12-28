<?php


namespace Google\Service\AndroidPublisher;

class ListDeviceTierConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'deviceTierConfigs';
  protected $deviceTierConfigsType = DeviceTierConfig::class;
  protected $deviceTierConfigsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDeviceTierConfigs($deviceTierConfigs)
  {
    $this->deviceTierConfigs = $deviceTierConfigs;
  }
  
  public function getDeviceTierConfigs()
  {
    return $this->deviceTierConfigs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListDeviceTierConfigsResponse::class, 'Google_Service_AndroidPublisher_ListDeviceTierConfigsResponse');
