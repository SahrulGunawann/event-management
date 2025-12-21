<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AssetDiscoveryStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SCHEDULED = 'SCHEDULED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public $lastRunDuration;
  
  public $lastRunTime;
  
  public $message;
  
  public $state;
  protected $statsType = GoogleCloudDataplexV1AssetDiscoveryStatusStats::class;
  protected $statsDataType = '';
  
  public $updateTime;

  
  public function setLastRunDuration($lastRunDuration)
  {
    $this->lastRunDuration = $lastRunDuration;
  }
  
  public function getLastRunDuration()
  {
    return $this->lastRunDuration;
  }
  
  public function setLastRunTime($lastRunTime)
  {
    $this->lastRunTime = $lastRunTime;
  }
  
  public function getLastRunTime()
  {
    return $this->lastRunTime;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStats(GoogleCloudDataplexV1AssetDiscoveryStatusStats $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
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


class_alias(GoogleCloudDataplexV1AssetDiscoveryStatus::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AssetDiscoveryStatus');
