<?php


namespace Google\Service\AndroidManagement;

class StartLostModeStatus extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_SUCCESS = 'SUCCESS';
  
  public const STATUS_RESET_PASSWORD_RECENTLY = 'RESET_PASSWORD_RECENTLY';
  
  public const STATUS_USER_EXIT_LOST_MODE_RECENTLY = 'USER_EXIT_LOST_MODE_RECENTLY';
  
  public const STATUS_ALREADY_IN_LOST_MODE = 'ALREADY_IN_LOST_MODE';
  
  public $status;

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(StartLostModeStatus::class, 'Google_Service_AndroidManagement_StartLostModeStatus');
