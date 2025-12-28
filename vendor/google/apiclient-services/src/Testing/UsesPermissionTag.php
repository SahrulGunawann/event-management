<?php


namespace Google\Service\Testing;

class UsesPermissionTag extends \Google\Model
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


class_alias(UsesPermissionTag::class, 'Google_Service_Testing_UsesPermissionTag');
