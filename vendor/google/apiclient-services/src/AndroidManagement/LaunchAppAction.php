<?php


namespace Google\Service\AndroidManagement;

class LaunchAppAction extends \Google\Model
{
  
  public $packageName;

  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
}


class_alias(LaunchAppAction::class, 'Google_Service_AndroidManagement_LaunchAppAction');
