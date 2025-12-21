<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryResourceInstancePropertiesKernelVersionVersion extends \Google\Model
{
  
  public $build;
  
  public $major;
  
  public $minor;
  
  public $patch;
  
  public $remainder;

  
  public function setBuild($build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
  
  public function setMajor($major)
  {
    $this->major = $major;
  }
  
  public function getMajor()
  {
    return $this->major;
  }
  
  public function setMinor($minor)
  {
    $this->minor = $minor;
  }
  
  public function getMinor()
  {
    return $this->minor;
  }
  
  public function setPatch($patch)
  {
    $this->patch = $patch;
  }
  
  public function getPatch()
  {
    return $this->patch;
  }
  
  public function setRemainder($remainder)
  {
    $this->remainder = $remainder;
  }
  
  public function getRemainder()
  {
    return $this->remainder;
  }
}


class_alias(SapDiscoveryResourceInstancePropertiesKernelVersionVersion::class, 'Google_Service_WorkloadManager_SapDiscoveryResourceInstancePropertiesKernelVersionVersion');
