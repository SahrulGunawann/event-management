<?php


namespace Google\Service\Storage;

class BucketSoftDeletePolicy extends \Google\Model
{
  
  public $effectiveTime;
  
  public $retentionDurationSeconds;

  
  public function setEffectiveTime($effectiveTime)
  {
    $this->effectiveTime = $effectiveTime;
  }
  
  public function getEffectiveTime()
  {
    return $this->effectiveTime;
  }
  
  public function setRetentionDurationSeconds($retentionDurationSeconds)
  {
    $this->retentionDurationSeconds = $retentionDurationSeconds;
  }
  
  public function getRetentionDurationSeconds()
  {
    return $this->retentionDurationSeconds;
  }
}


class_alias(BucketSoftDeletePolicy::class, 'Google_Service_Storage_BucketSoftDeletePolicy');
