<?php


namespace Google\Service\SQLAdmin;

class PerformanceCaptureConfig extends \Google\Model
{
  
  public $enabled;
  
  public $probeThreshold;
  
  public $probingIntervalSeconds;
  
  public $runningThreadsThreshold;
  
  public $secondsBehindSourceThreshold;
  
  public $transactionDurationThreshold;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setProbeThreshold($probeThreshold)
  {
    $this->probeThreshold = $probeThreshold;
  }
  
  public function getProbeThreshold()
  {
    return $this->probeThreshold;
  }
  
  public function setProbingIntervalSeconds($probingIntervalSeconds)
  {
    $this->probingIntervalSeconds = $probingIntervalSeconds;
  }
  
  public function getProbingIntervalSeconds()
  {
    return $this->probingIntervalSeconds;
  }
  
  public function setRunningThreadsThreshold($runningThreadsThreshold)
  {
    $this->runningThreadsThreshold = $runningThreadsThreshold;
  }
  
  public function getRunningThreadsThreshold()
  {
    return $this->runningThreadsThreshold;
  }
  
  public function setSecondsBehindSourceThreshold($secondsBehindSourceThreshold)
  {
    $this->secondsBehindSourceThreshold = $secondsBehindSourceThreshold;
  }
  
  public function getSecondsBehindSourceThreshold()
  {
    return $this->secondsBehindSourceThreshold;
  }
  
  public function setTransactionDurationThreshold($transactionDurationThreshold)
  {
    $this->transactionDurationThreshold = $transactionDurationThreshold;
  }
  
  public function getTransactionDurationThreshold()
  {
    return $this->transactionDurationThreshold;
  }
}


class_alias(PerformanceCaptureConfig::class, 'Google_Service_SQLAdmin_PerformanceCaptureConfig');
