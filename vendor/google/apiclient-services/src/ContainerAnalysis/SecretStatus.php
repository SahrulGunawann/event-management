<?php


namespace Google\Service\ContainerAnalysis;

class SecretStatus extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_VALID = 'VALID';
  
  public const STATUS_INVALID = 'INVALID';
  
  public $message;
  
  public $status;
  
  public $updateTime;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(SecretStatus::class, 'Google_Service_ContainerAnalysis_SecretStatus');
