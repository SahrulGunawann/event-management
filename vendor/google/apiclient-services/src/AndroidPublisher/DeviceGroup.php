<?php


namespace Google\Service\AndroidPublisher;

class DeviceGroup extends \Google\Collection
{
  protected $collection_key = 'deviceSelectors';
  protected $deviceSelectorsType = DeviceSelector::class;
  protected $deviceSelectorsDataType = 'array';
  
  public $name;

  
  public function setDeviceSelectors($deviceSelectors)
  {
    $this->deviceSelectors = $deviceSelectors;
  }
  
  public function getDeviceSelectors()
  {
    return $this->deviceSelectors;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(DeviceGroup::class, 'Google_Service_AndroidPublisher_DeviceGroup');
