<?php


namespace Google\Service\YouTube;

class LiveStreamHealthStatus extends \Google\Collection
{
  public const STATUS_good = 'good';
  public const STATUS_ok = 'ok';
  public const STATUS_bad = 'bad';
  public const STATUS_noData = 'noData';
  public const STATUS_revoked = 'revoked';
  protected $collection_key = 'configurationIssues';
  protected $configurationIssuesType = LiveStreamConfigurationIssue::class;
  protected $configurationIssuesDataType = 'array';
  
  public $lastUpdateTimeSeconds;
  
  public $status;

  
  public function setConfigurationIssues($configurationIssues)
  {
    $this->configurationIssues = $configurationIssues;
  }
  
  public function getConfigurationIssues()
  {
    return $this->configurationIssues;
  }
  
  public function setLastUpdateTimeSeconds($lastUpdateTimeSeconds)
  {
    $this->lastUpdateTimeSeconds = $lastUpdateTimeSeconds;
  }
  
  public function getLastUpdateTimeSeconds()
  {
    return $this->lastUpdateTimeSeconds;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(LiveStreamHealthStatus::class, 'Google_Service_YouTube_LiveStreamHealthStatus');
