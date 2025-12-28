<?php


namespace Google\Service\AndroidEnterprise;

class DevicesListResponse extends \Google\Collection
{
  protected $collection_key = 'device';
  protected $deviceType = Device::class;
  protected $deviceDataType = 'array';

  
  public function setDevice($device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
}


class_alias(DevicesListResponse::class, 'Google_Service_AndroidEnterprise_DevicesListResponse');
