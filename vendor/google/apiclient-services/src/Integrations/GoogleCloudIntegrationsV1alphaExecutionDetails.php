<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaExecutionDetails extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_PROCESSING = 'PROCESSING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_RETRY_ON_HOLD = 'RETRY_ON_HOLD';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  protected $collection_key = 'executionSnapshots';
  protected $attemptStatsType = GoogleCloudIntegrationsV1alphaAttemptStats::class;
  protected $attemptStatsDataType = 'array';
  
  public $eventExecutionSnapshotsSize;
  protected $executionSnapshotsType = GoogleCloudIntegrationsV1alphaExecutionSnapshot::class;
  protected $executionSnapshotsDataType = 'array';
  
  public $state;

  
  public function setAttemptStats($attemptStats)
  {
    $this->attemptStats = $attemptStats;
  }
  
  public function getAttemptStats()
  {
    return $this->attemptStats;
  }
  
  public function setEventExecutionSnapshotsSize($eventExecutionSnapshotsSize)
  {
    $this->eventExecutionSnapshotsSize = $eventExecutionSnapshotsSize;
  }
  
  public function getEventExecutionSnapshotsSize()
  {
    return $this->eventExecutionSnapshotsSize;
  }
  
  public function setExecutionSnapshots($executionSnapshots)
  {
    $this->executionSnapshots = $executionSnapshots;
  }
  
  public function getExecutionSnapshots()
  {
    return $this->executionSnapshots;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaExecutionDetails::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaExecutionDetails');
