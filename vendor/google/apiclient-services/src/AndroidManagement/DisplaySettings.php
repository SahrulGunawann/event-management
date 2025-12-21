<?php


namespace Google\Service\AndroidManagement;

class DisplaySettings extends \Google\Model
{
  protected $screenBrightnessSettingsType = ScreenBrightnessSettings::class;
  protected $screenBrightnessSettingsDataType = '';
  protected $screenTimeoutSettingsType = ScreenTimeoutSettings::class;
  protected $screenTimeoutSettingsDataType = '';

  
  public function setScreenBrightnessSettings(ScreenBrightnessSettings $screenBrightnessSettings)
  {
    $this->screenBrightnessSettings = $screenBrightnessSettings;
  }
  
  public function getScreenBrightnessSettings()
  {
    return $this->screenBrightnessSettings;
  }
  
  public function setScreenTimeoutSettings(ScreenTimeoutSettings $screenTimeoutSettings)
  {
    $this->screenTimeoutSettings = $screenTimeoutSettings;
  }
  
  public function getScreenTimeoutSettings()
  {
    return $this->screenTimeoutSettings;
  }
}


class_alias(DisplaySettings::class, 'Google_Service_AndroidManagement_DisplaySettings');
