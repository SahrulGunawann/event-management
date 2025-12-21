<?php


namespace Google\Service\CloudDeploy;

class Retry extends \Google\Model
{
  
  public const BACKOFF_MODE_BACKOFF_MODE_UNSPECIFIED = 'BACKOFF_MODE_UNSPECIFIED';
  
  public const BACKOFF_MODE_BACKOFF_MODE_LINEAR = 'BACKOFF_MODE_LINEAR';
  
  public const BACKOFF_MODE_BACKOFF_MODE_EXPONENTIAL = 'BACKOFF_MODE_EXPONENTIAL';
  
  public $attempts;
  
  public $backoffMode;
  
  public $wait;

  
  public function setAttempts($attempts)
  {
    $this->attempts = $attempts;
  }
  
  public function getAttempts()
  {
    return $this->attempts;
  }
  
  public function setBackoffMode($backoffMode)
  {
    $this->backoffMode = $backoffMode;
  }
  
  public function getBackoffMode()
  {
    return $this->backoffMode;
  }
  
  public function setWait($wait)
  {
    $this->wait = $wait;
  }
  
  public function getWait()
  {
    return $this->wait;
  }
}


class_alias(Retry::class, 'Google_Service_CloudDeploy_Retry');
