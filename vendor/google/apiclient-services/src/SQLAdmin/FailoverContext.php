<?php


namespace Google\Service\SQLAdmin;

class FailoverContext extends \Google\Model
{
  
  public $kind;
  
  public $settingsVersion;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSettingsVersion($settingsVersion)
  {
    $this->settingsVersion = $settingsVersion;
  }
  
  public function getSettingsVersion()
  {
    return $this->settingsVersion;
  }
}


class_alias(FailoverContext::class, 'Google_Service_SQLAdmin_FailoverContext');
