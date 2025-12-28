<?php


namespace Google\Service\AndroidPublisher;

class Grant extends \Google\Collection
{
  protected $collection_key = 'appLevelPermissions';
  
  public $appLevelPermissions;
  
  public $name;
  
  public $packageName;

  
  public function setAppLevelPermissions($appLevelPermissions)
  {
    $this->appLevelPermissions = $appLevelPermissions;
  }
  
  public function getAppLevelPermissions()
  {
    return $this->appLevelPermissions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
}


class_alias(Grant::class, 'Google_Service_AndroidPublisher_Grant');
