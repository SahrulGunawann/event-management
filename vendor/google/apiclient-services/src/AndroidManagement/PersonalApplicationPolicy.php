<?php


namespace Google\Service\AndroidManagement;

class PersonalApplicationPolicy extends \Google\Model
{
  
  public const INSTALL_TYPE_INSTALL_TYPE_UNSPECIFIED = 'INSTALL_TYPE_UNSPECIFIED';
  
  public const INSTALL_TYPE_BLOCKED = 'BLOCKED';
  
  public const INSTALL_TYPE_AVAILABLE = 'AVAILABLE';
  
  public $installType;
  
  public $packageName;

  
  public function setInstallType($installType)
  {
    $this->installType = $installType;
  }
  
  public function getInstallType()
  {
    return $this->installType;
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


class_alias(PersonalApplicationPolicy::class, 'Google_Service_AndroidManagement_PersonalApplicationPolicy');
