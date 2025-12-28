<?php


namespace Google\Service\Compute;

class RegionInstanceGroupManagersSetTargetPoolsRequest extends \Google\Collection
{
  protected $collection_key = 'targetPools';
  
  public $fingerprint;
  
  public $targetPools;

  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setTargetPools($targetPools)
  {
    $this->targetPools = $targetPools;
  }
  
  public function getTargetPools()
  {
    return $this->targetPools;
  }
}


class_alias(RegionInstanceGroupManagersSetTargetPoolsRequest::class, 'Google_Service_Compute_RegionInstanceGroupManagersSetTargetPoolsRequest');
