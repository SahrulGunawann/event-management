<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterPartnerapiV1mainRetentionSettings extends \Google\Model
{
  
  public const RETENTION_UNIT_RETENTION_UNIT_UNSPECIFIED = 'RETENTION_UNIT_UNSPECIFIED';
  
  public const RETENTION_UNIT_COUNT = 'COUNT';
  
  public const RETENTION_UNIT_TIME = 'TIME';
  
  public const RETENTION_UNIT_DURATION = 'DURATION';
  
  public const RETENTION_UNIT_RETENTION_UNIT_OTHER = 'RETENTION_UNIT_OTHER';
  
  public $durationBasedRetention;
  
  public $quantityBasedRetention;
  
  public $retentionUnit;
  
  public $timeBasedRetention;
  
  public $timestampBasedRetentionTime;

  
  public function setDurationBasedRetention($durationBasedRetention)
  {
    $this->durationBasedRetention = $durationBasedRetention;
  }
  
  public function getDurationBasedRetention()
  {
    return $this->durationBasedRetention;
  }
  
  public function setQuantityBasedRetention($quantityBasedRetention)
  {
    $this->quantityBasedRetention = $quantityBasedRetention;
  }
  
  public function getQuantityBasedRetention()
  {
    return $this->quantityBasedRetention;
  }
  
  public function setRetentionUnit($retentionUnit)
  {
    $this->retentionUnit = $retentionUnit;
  }
  
  public function getRetentionUnit()
  {
    return $this->retentionUnit;
  }
  
  public function setTimeBasedRetention($timeBasedRetention)
  {
    $this->timeBasedRetention = $timeBasedRetention;
  }
  
  public function getTimeBasedRetention()
  {
    return $this->timeBasedRetention;
  }
  
  public function setTimestampBasedRetentionTime($timestampBasedRetentionTime)
  {
    $this->timestampBasedRetentionTime = $timestampBasedRetentionTime;
  }
  
  public function getTimestampBasedRetentionTime()
  {
    return $this->timestampBasedRetentionTime;
  }
}


class_alias(StorageDatabasecenterPartnerapiV1mainRetentionSettings::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterPartnerapiV1mainRetentionSettings');
