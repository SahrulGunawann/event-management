<?php


namespace Google\Service\CloudDeploy;

class RetryPhase extends \Google\Collection
{
  
  public const BACKOFF_MODE_BACKOFF_MODE_UNSPECIFIED = 'BACKOFF_MODE_UNSPECIFIED';
  
  public const BACKOFF_MODE_BACKOFF_MODE_LINEAR = 'BACKOFF_MODE_LINEAR';
  
  public const BACKOFF_MODE_BACKOFF_MODE_EXPONENTIAL = 'BACKOFF_MODE_EXPONENTIAL';
  protected $collection_key = 'attempts';
  protected $attemptsType = RetryAttempt::class;
  protected $attemptsDataType = 'array';
  
  public $backoffMode;
  
  public $totalAttempts;

  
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
  
  public function setTotalAttempts($totalAttempts)
  {
    $this->totalAttempts = $totalAttempts;
  }
  
  public function getTotalAttempts()
  {
    return $this->totalAttempts;
  }
}


class_alias(RetryPhase::class, 'Google_Service_CloudDeploy_RetryPhase');
