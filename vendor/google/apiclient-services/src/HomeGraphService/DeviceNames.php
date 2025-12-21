<?php


namespace Google\Service\HomeGraphService;

class DeviceNames extends \Google\Collection
{
  protected $collection_key = 'nicknames';
  
  public $defaultNames;
  
  public $name;
  
  public $nicknames;

  
  public function setDefaultNames($defaultNames)
  {
    $this->defaultNames = $defaultNames;
  }
  
  public function getDefaultNames()
  {
    return $this->defaultNames;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNicknames($nicknames)
  {
    $this->nicknames = $nicknames;
  }
  
  public function getNicknames()
  {
    return $this->nicknames;
  }
}


class_alias(DeviceNames::class, 'Google_Service_HomeGraphService_DeviceNames');
