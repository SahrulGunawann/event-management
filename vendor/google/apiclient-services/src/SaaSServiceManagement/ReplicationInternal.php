<?php


namespace Google\Service\SaaSServiceManagement;

class ReplicationInternal extends \Google\Collection
{
  
  public const STATE_REPLICATION_STATE_UNSPECIFIED = 'REPLICATION_STATE_UNSPECIFIED';
  
  public const STATE_REPLICATION_STATE_PENDING = 'REPLICATION_STATE_PENDING';
  
  public const STATE_REPLICATION_STATE_RUNNING = 'REPLICATION_STATE_RUNNING';
  
  public const STATE_REPLICATION_STATE_FAILED = 'REPLICATION_STATE_FAILED';
  
  public const STATE_REPLICATION_STATE_SUCCEEDED = 'REPLICATION_STATE_SUCCEEDED';
  protected $collection_key = 'targetLocations';
  
  public $annotations;
  
  public $createTime;
  
  public $etag;
  
  public $labels;
  
  public $maxRetryCount;
  
  public $name;
  
  public $payload;
  
  public $state;
  protected $statsType = ReplicationStats::class;
  protected $statsDataType = 'map';
  
  public $targetLocations;
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMaxRetryCount($maxRetryCount)
  {
    $this->maxRetryCount = $maxRetryCount;
  }
  
  public function getMaxRetryCount()
  {
    return $this->maxRetryCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStats($stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
  
  public function setTargetLocations($targetLocations)
  {
    $this->targetLocations = $targetLocations;
  }
  
  public function getTargetLocations()
  {
    return $this->targetLocations;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(ReplicationInternal::class, 'Google_Service_SaaSServiceManagement_ReplicationInternal');
