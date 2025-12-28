<?php


namespace Google\Service\AndroidManagement;

class ScreenTimeoutSettings extends \Google\Model
{
  
  public const SCREEN_TIMEOUT_MODE_SCREEN_TIMEOUT_MODE_UNSPECIFIED = 'SCREEN_TIMEOUT_MODE_UNSPECIFIED';
  
  public const SCREEN_TIMEOUT_MODE_SCREEN_TIMEOUT_USER_CHOICE = 'SCREEN_TIMEOUT_USER_CHOICE';
  
  public const SCREEN_TIMEOUT_MODE_SCREEN_TIMEOUT_ENFORCED = 'SCREEN_TIMEOUT_ENFORCED';
  
  public $screenTimeout;
  
  public $screenTimeoutMode;

  
  public function setScreenTimeout($screenTimeout)
  {
    $this->screenTimeout = $screenTimeout;
  }
  
  public function getScreenTimeout()
  {
    return $this->screenTimeout;
  }
  
  public function setScreenTimeoutMode($screenTimeoutMode)
  {
    $this->screenTimeoutMode = $screenTimeoutMode;
  }
  
  public function getScreenTimeoutMode()
  {
    return $this->screenTimeoutMode;
  }
}


class_alias(ScreenTimeoutSettings::class, 'Google_Service_AndroidManagement_ScreenTimeoutSettings');
