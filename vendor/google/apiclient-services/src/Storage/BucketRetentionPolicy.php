<?php


namespace Google\Service\Storage;

class BucketRetentionPolicy extends \Google\Model
{
  
  public $effectiveTime;
  
  public $isLocked;
  
  public $retentionPeriod;

  
  public function setEffectiveTime($effectiveTime)
  {
    $this->effectiveTime = $effectiveTime;
  }
  
  public function getEffectiveTime()
  {
    return $this->effectiveTime;
  }
  
  public function setIsLocked($isLocked)
  {
    $this->isLocked = $isLocked;
  }
  
  public function getIsLocked()
  {
    return $this->isLocked;
  }
  
  public function setRetentionPeriod($retentionPeriod)
  {
    $this->retentionPeriod = $retentionPeriod;
  }
  
  public function getRetentionPeriod()
  {
    return $this->retentionPeriod;
  }
}


class_alias(BucketRetentionPolicy::class, 'Google_Service_Storage_BucketRetentionPolicy');
