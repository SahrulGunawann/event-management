<?php


namespace Google\Service\Appengine;

class LivenessCheck extends \Google\Model
{
  
  public $checkInterval;
  
  public $failureThreshold;
  
  public $host;
  
  public $initialDelay;
  
  public $path;
  
  public $successThreshold;
  
  public $timeout;

  
  public function setCheckInterval($checkInterval)
  {
    $this->checkInterval = $checkInterval;
  }
  
  public function getCheckInterval()
  {
    return $this->checkInterval;
  }
  
  public function setFailureThreshold($failureThreshold)
  {
    $this->failureThreshold = $failureThreshold;
  }
  
  public function getFailureThreshold()
  {
    return $this->failureThreshold;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setInitialDelay($initialDelay)
  {
    $this->initialDelay = $initialDelay;
  }
  
  public function getInitialDelay()
  {
    return $this->initialDelay;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setSuccessThreshold($successThreshold)
  {
    $this->successThreshold = $successThreshold;
  }
  
  public function getSuccessThreshold()
  {
    return $this->successThreshold;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(LivenessCheck::class, 'Google_Service_Appengine_LivenessCheck');
