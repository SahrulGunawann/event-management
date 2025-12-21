<?php


namespace Google\Service\AndroidManagement;

class ScreenBrightnessSettings extends \Google\Model
{
  
  public const SCREEN_BRIGHTNESS_MODE_SCREEN_BRIGHTNESS_MODE_UNSPECIFIED = 'SCREEN_BRIGHTNESS_MODE_UNSPECIFIED';
  
  public const SCREEN_BRIGHTNESS_MODE_BRIGHTNESS_USER_CHOICE = 'BRIGHTNESS_USER_CHOICE';
  
  public const SCREEN_BRIGHTNESS_MODE_BRIGHTNESS_AUTOMATIC = 'BRIGHTNESS_AUTOMATIC';
  
  public const SCREEN_BRIGHTNESS_MODE_BRIGHTNESS_FIXED = 'BRIGHTNESS_FIXED';
  
  public $screenBrightness;
  
  public $screenBrightnessMode;

  
  public function setScreenBrightness($screenBrightness)
  {
    $this->screenBrightness = $screenBrightness;
  }
  
  public function getScreenBrightness()
  {
    return $this->screenBrightness;
  }
  
  public function setScreenBrightnessMode($screenBrightnessMode)
  {
    $this->screenBrightnessMode = $screenBrightnessMode;
  }
  
  public function getScreenBrightnessMode()
  {
    return $this->screenBrightnessMode;
  }
}


class_alias(ScreenBrightnessSettings::class, 'Google_Service_AndroidManagement_ScreenBrightnessSettings');
