<?php


namespace Google\Service\AndroidPublisher;

class UsesPermission extends \Google\Model
{
  
  public $maxSdkVersion;
  
  public $name;

  
  public function setMaxSdkVersion($maxSdkVersion)
  {
    $this->maxSdkVersion = $maxSdkVersion;
  }
  
  public function getMaxSdkVersion()
  {
    return $this->maxSdkVersion;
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


class_alias(UsesPermission::class, 'Google_Service_AndroidPublisher_UsesPermission');
