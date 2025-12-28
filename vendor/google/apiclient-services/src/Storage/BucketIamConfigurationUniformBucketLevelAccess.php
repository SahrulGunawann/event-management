<?php


namespace Google\Service\Storage;

class BucketIamConfigurationUniformBucketLevelAccess extends \Google\Model
{
  
  public $enabled;
  
  public $lockedTime;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setLockedTime($lockedTime)
  {
    $this->lockedTime = $lockedTime;
  }
  
  public function getLockedTime()
  {
    return $this->lockedTime;
  }
}


class_alias(BucketIamConfigurationUniformBucketLevelAccess::class, 'Google_Service_Storage_BucketIamConfigurationUniformBucketLevelAccess');
