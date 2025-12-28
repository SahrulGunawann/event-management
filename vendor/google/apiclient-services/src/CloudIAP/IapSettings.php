<?php


namespace Google\Service\CloudIAP;

class IapSettings extends \Google\Model
{
  protected $accessSettingsType = AccessSettings::class;
  protected $accessSettingsDataType = '';
  protected $applicationSettingsType = ApplicationSettings::class;
  protected $applicationSettingsDataType = '';
  
  public $name;

  
  public function setAccessSettings(AccessSettings $accessSettings)
  {
    $this->accessSettings = $accessSettings;
  }
  
  public function getAccessSettings()
  {
    return $this->accessSettings;
  }
  
  public function setApplicationSettings(ApplicationSettings $applicationSettings)
  {
    $this->applicationSettings = $applicationSettings;
  }
  
  public function getApplicationSettings()
  {
    return $this->applicationSettings;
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


class_alias(IapSettings::class, 'Google_Service_CloudIAP_IapSettings');
