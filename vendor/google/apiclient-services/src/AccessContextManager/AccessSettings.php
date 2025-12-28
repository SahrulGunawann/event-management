<?php


namespace Google\Service\AccessContextManager;

class AccessSettings extends \Google\Collection
{
  protected $collection_key = 'accessLevels';
  
  public $accessLevels;
  protected $sessionSettingsType = SessionSettings::class;
  protected $sessionSettingsDataType = '';

  
  public function setAccessLevels($accessLevels)
  {
    $this->accessLevels = $accessLevels;
  }
  
  public function getAccessLevels()
  {
    return $this->accessLevels;
  }
  
  public function setSessionSettings(SessionSettings $sessionSettings)
  {
    $this->sessionSettings = $sessionSettings;
  }
  
  public function getSessionSettings()
  {
    return $this->sessionSettings;
  }
}


class_alias(AccessSettings::class, 'Google_Service_AccessContextManager_AccessSettings');
