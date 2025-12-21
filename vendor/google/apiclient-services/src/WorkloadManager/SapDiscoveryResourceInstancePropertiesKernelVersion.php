<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryResourceInstancePropertiesKernelVersion extends \Google\Model
{
  protected $distroKernelType = SapDiscoveryResourceInstancePropertiesKernelVersionVersion::class;
  protected $distroKernelDataType = '';
  protected $osKernelType = SapDiscoveryResourceInstancePropertiesKernelVersionVersion::class;
  protected $osKernelDataType = '';
  
  public $rawString;

  
  public function setDistroKernel(SapDiscoveryResourceInstancePropertiesKernelVersionVersion $distroKernel)
  {
    $this->distroKernel = $distroKernel;
  }
  
  public function getDistroKernel()
  {
    return $this->distroKernel;
  }
  
  public function setOsKernel(SapDiscoveryResourceInstancePropertiesKernelVersionVersion $osKernel)
  {
    $this->osKernel = $osKernel;
  }
  
  public function getOsKernel()
  {
    return $this->osKernel;
  }
  
  public function setRawString($rawString)
  {
    $this->rawString = $rawString;
  }
  
  public function getRawString()
  {
    return $this->rawString;
  }
}


class_alias(SapDiscoveryResourceInstancePropertiesKernelVersion::class, 'Google_Service_WorkloadManager_SapDiscoveryResourceInstancePropertiesKernelVersion');
