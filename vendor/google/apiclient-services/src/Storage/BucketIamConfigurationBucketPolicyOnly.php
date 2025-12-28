<?php


namespace Google\Service\Storage;

class BucketIamConfigurationBucketPolicyOnly extends \Google\Model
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


class_alias(BucketIamConfigurationBucketPolicyOnly::class, 'Google_Service_Storage_BucketIamConfigurationBucketPolicyOnly');
