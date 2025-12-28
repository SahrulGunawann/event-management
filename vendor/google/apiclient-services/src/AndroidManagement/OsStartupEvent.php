<?php


namespace Google\Service\AndroidManagement;

class OsStartupEvent extends \Google\Model
{
  
  public const VERIFIED_BOOT_STATE_VERIFIED_BOOT_STATE_UNSPECIFIED = 'VERIFIED_BOOT_STATE_UNSPECIFIED';
  
  public const VERIFIED_BOOT_STATE_GREEN = 'GREEN';
  
  public const VERIFIED_BOOT_STATE_YELLOW = 'YELLOW';
  
  public const VERIFIED_BOOT_STATE_ORANGE = 'ORANGE';
  
  public const VERITY_MODE_DM_VERITY_MODE_UNSPECIFIED = 'DM_VERITY_MODE_UNSPECIFIED';
  
  public const VERITY_MODE_ENFORCING = 'ENFORCING';
  
  public const VERITY_MODE_IO_ERROR = 'IO_ERROR';
  
  public const VERITY_MODE_DISABLED = 'DISABLED';
  
  public $verifiedBootState;
  
  public $verityMode;

  
  public function setVerifiedBootState($verifiedBootState)
  {
    $this->verifiedBootState = $verifiedBootState;
  }
  
  public function getVerifiedBootState()
  {
    return $this->verifiedBootState;
  }
  
  public function setVerityMode($verityMode)
  {
    $this->verityMode = $verityMode;
  }
  
  public function getVerityMode()
  {
    return $this->verityMode;
  }
}


class_alias(OsStartupEvent::class, 'Google_Service_AndroidManagement_OsStartupEvent');
