<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1QaScorecardRevision extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_EDITABLE = 'EDITABLE';
  
  public const STATE_TRAINING = 'TRAINING';
  
  public const STATE_TRAINING_FAILED = 'TRAINING_FAILED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_TRAINING_CANCELLED = 'TRAINING_CANCELLED';
  protected $collection_key = 'alternateIds';
  
  public $alternateIds;
  
  public $createTime;
  
  public $name;
  protected $snapshotType = GoogleCloudContactcenterinsightsV1QaScorecard::class;
  protected $snapshotDataType = '';
  
  public $state;

  
  public function setAlternateIds($alternateIds)
  {
    $this->alternateIds = $alternateIds;
  }
  
  public function getAlternateIds()
  {
    return $this->alternateIds;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSnapshot(GoogleCloudContactcenterinsightsV1QaScorecard $snapshot)
  {
    $this->snapshot = $snapshot;
  }
  
  public function getSnapshot()
  {
    return $this->snapshot;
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


class_alias(GoogleCloudContactcenterinsightsV1QaScorecardRevision::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1QaScorecardRevision');
