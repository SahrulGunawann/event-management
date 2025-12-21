<?php


namespace Google\Service\CloudAlloyDBAdmin;

class UpgradeClusterStatus extends \Google\Collection
{
  
  public const SOURCE_VERSION_DATABASE_VERSION_UNSPECIFIED = 'DATABASE_VERSION_UNSPECIFIED';
  
  public const SOURCE_VERSION_POSTGRES_13 = 'POSTGRES_13';
  
  public const SOURCE_VERSION_POSTGRES_14 = 'POSTGRES_14';
  
  public const SOURCE_VERSION_POSTGRES_15 = 'POSTGRES_15';
  
  public const SOURCE_VERSION_POSTGRES_16 = 'POSTGRES_16';
  
  public const SOURCE_VERSION_POSTGRES_17 = 'POSTGRES_17';
  
  public const STATE_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATE_NOT_STARTED = 'NOT_STARTED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_SUCCESS = 'SUCCESS';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_PARTIAL_SUCCESS = 'PARTIAL_SUCCESS';
  
  public const STATE_CANCEL_IN_PROGRESS = 'CANCEL_IN_PROGRESS';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const TARGET_VERSION_DATABASE_VERSION_UNSPECIFIED = 'DATABASE_VERSION_UNSPECIFIED';
  
  public const TARGET_VERSION_POSTGRES_13 = 'POSTGRES_13';
  
  public const TARGET_VERSION_POSTGRES_14 = 'POSTGRES_14';
  
  public const TARGET_VERSION_POSTGRES_15 = 'POSTGRES_15';
  
  public const TARGET_VERSION_POSTGRES_16 = 'POSTGRES_16';
  
  public const TARGET_VERSION_POSTGRES_17 = 'POSTGRES_17';
  protected $collection_key = 'stages';
  
  public $cancellable;
  
  public $sourceVersion;
  protected $stagesType = StageStatus::class;
  protected $stagesDataType = 'array';
  
  public $state;
  
  public $targetVersion;

  
  public function setCancellable($cancellable)
  {
    $this->cancellable = $cancellable;
  }
  
  public function getCancellable()
  {
    return $this->cancellable;
  }
  
  public function setSourceVersion($sourceVersion)
  {
    $this->sourceVersion = $sourceVersion;
  }
  
  public function getSourceVersion()
  {
    return $this->sourceVersion;
  }
  
  public function setStages($stages)
  {
    $this->stages = $stages;
  }
  
  public function getStages()
  {
    return $this->stages;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargetVersion($targetVersion)
  {
    $this->targetVersion = $targetVersion;
  }
  
  public function getTargetVersion()
  {
    return $this->targetVersion;
  }
}


class_alias(UpgradeClusterStatus::class, 'Google_Service_CloudAlloyDBAdmin_UpgradeClusterStatus');
