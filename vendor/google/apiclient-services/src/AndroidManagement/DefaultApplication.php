<?php


namespace Google\Service\AndroidManagement;

class DefaultApplication extends \Google\Model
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


class_alias(DefaultApplication::class, 'Google_Service_AndroidManagement_DefaultApplication');
