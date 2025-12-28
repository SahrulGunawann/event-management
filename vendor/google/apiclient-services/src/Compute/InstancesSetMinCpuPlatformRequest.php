<?php


namespace Google\Service\Compute;

class InstancesSetMinCpuPlatformRequest extends \Google\Model
{
  
  public $minCpuPlatform;

  
  public function setMinCpuPlatform($minCpuPlatform)
  {
    $this->minCpuPlatform = $minCpuPlatform;
  }
  
  public function getMinCpuPlatform()
  {
    return $this->minCpuPlatform;
  }
}


class_alias(InstancesSetMinCpuPlatformRequest::class, 'Google_Service_Compute_InstancesSetMinCpuPlatformRequest');
