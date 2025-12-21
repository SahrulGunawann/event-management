<?php


namespace Google\Service\Compute;

class DiskAsyncReplication extends \Google\Model
{
  
  public $consistencyGroupPolicy;
  
  public $consistencyGroupPolicyId;
  
  public $disk;
  
  public $diskId;

  
  public function setConsistencyGroupPolicy($consistencyGroupPolicy)
  {
    $this->consistencyGroupPolicy = $consistencyGroupPolicy;
  }
  
  public function getConsistencyGroupPolicy()
  {
    return $this->consistencyGroupPolicy;
  }
  
  public function setConsistencyGroupPolicyId($consistencyGroupPolicyId)
  {
    $this->consistencyGroupPolicyId = $consistencyGroupPolicyId;
  }
  
  public function getConsistencyGroupPolicyId()
  {
    return $this->consistencyGroupPolicyId;
  }
  
  public function setDisk($disk)
  {
    $this->disk = $disk;
  }
  
  public function getDisk()
  {
    return $this->disk;
  }
  
  public function setDiskId($diskId)
  {
    $this->diskId = $diskId;
  }
  
  public function getDiskId()
  {
    return $this->diskId;
  }
}


class_alias(DiskAsyncReplication::class, 'Google_Service_Compute_DiskAsyncReplication');
