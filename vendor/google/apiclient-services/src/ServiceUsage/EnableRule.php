<?php


namespace Google\Service\ServiceUsage;

class EnableRule extends \Google\Collection
{
  
  public const ENABLE_TYPE_ENABLE_TYPE_UNSPECIFIED = 'ENABLE_TYPE_UNSPECIFIED';
  
  public const ENABLE_TYPE_CLIENT = 'CLIENT';
  
  public const ENABLE_TYPE_RESOURCE = 'RESOURCE';
  
  public const ENABLE_TYPE_V1_COMPATIBLE = 'V1_COMPATIBLE';
  protected $collection_key = 'values';
  
  public $enableType;
  
  public $groups;
  
  public $services;
  
  public $values;

  
  public function setEnableType($enableType)
  {
    $this->enableType = $enableType;
  }
  
  public function getEnableType()
  {
    return $this->enableType;
  }
  
  public function setGroups($groups)
  {
    $this->groups = $groups;
  }
  
  public function getGroups()
  {
    return $this->groups;
  }
  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(EnableRule::class, 'Google_Service_ServiceUsage_EnableRule');
