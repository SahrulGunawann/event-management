<?php


namespace Google\Service\CloudSearch;

class AckInfo extends \Google\Collection
{
  protected $collection_key = 'unackedDeviceIds';
  
  public $unackedDeviceCount;
  
  public $unackedDeviceIds;

  
  public function setUnackedDeviceCount($unackedDeviceCount)
  {
    $this->unackedDeviceCount = $unackedDeviceCount;
  }
  
  public function getUnackedDeviceCount()
  {
    return $this->unackedDeviceCount;
  }
  
  public function setUnackedDeviceIds($unackedDeviceIds)
  {
    $this->unackedDeviceIds = $unackedDeviceIds;
  }
  
  public function getUnackedDeviceIds()
  {
    return $this->unackedDeviceIds;
  }
}


class_alias(AckInfo::class, 'Google_Service_CloudSearch_AckInfo');
