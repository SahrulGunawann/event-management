<?php


namespace Google\Service\Storage;

class BucketIamConfiguration extends \Google\Model
{
  protected $bucketPolicyOnlyType = BucketIamConfigurationBucketPolicyOnly::class;
  protected $bucketPolicyOnlyDataType = '';
  
  public $publicAccessPrevention;
  protected $uniformBucketLevelAccessType = BucketIamConfigurationUniformBucketLevelAccess::class;
  protected $uniformBucketLevelAccessDataType = '';

  
  public function setBucketPolicyOnly(BucketIamConfigurationBucketPolicyOnly $bucketPolicyOnly)
  {
    $this->bucketPolicyOnly = $bucketPolicyOnly;
  }
  
  public function getBucketPolicyOnly()
  {
    return $this->bucketPolicyOnly;
  }
  
  public function setPublicAccessPrevention($publicAccessPrevention)
  {
    $this->publicAccessPrevention = $publicAccessPrevention;
  }
  
  public function getPublicAccessPrevention()
  {
    return $this->publicAccessPrevention;
  }
  
  public function setUniformBucketLevelAccess(BucketIamConfigurationUniformBucketLevelAccess $uniformBucketLevelAccess)
  {
    $this->uniformBucketLevelAccess = $uniformBucketLevelAccess;
  }
  
  public function getUniformBucketLevelAccess()
  {
    return $this->uniformBucketLevelAccess;
  }
}


class_alias(BucketIamConfiguration::class, 'Google_Service_Storage_BucketIamConfiguration');
