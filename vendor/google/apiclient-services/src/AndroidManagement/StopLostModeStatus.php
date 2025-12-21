<?php


namespace Google\Service\AndroidManagement;

class StopLostModeStatus extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_SUCCESS = 'SUCCESS';
  
  public const STATUS_NOT_IN_LOST_MODE = 'NOT_IN_LOST_MODE';
  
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


class_alias(StopLostModeStatus::class, 'Google_Service_AndroidManagement_StopLostModeStatus');
