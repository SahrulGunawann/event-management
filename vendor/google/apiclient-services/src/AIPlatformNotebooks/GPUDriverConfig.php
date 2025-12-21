<?php


namespace Google\Service\AIPlatformNotebooks;

class GPUDriverConfig extends \Google\Model
{
  
  public $customGpuDriverPath;
  
  public $enableGpuDriver;

  
  public function setCustomGpuDriverPath($customGpuDriverPath)
  {
    $this->customGpuDriverPath = $customGpuDriverPath;
  }
  
  public function getCustomGpuDriverPath()
  {
    return $this->customGpuDriverPath;
  }
  
  public function setEnableGpuDriver($enableGpuDriver)
  {
    $this->enableGpuDriver = $enableGpuDriver;
  }
  
  public function getEnableGpuDriver()
  {
    return $this->enableGpuDriver;
  }
}


class_alias(GPUDriverConfig::class, 'Google_Service_AIPlatformNotebooks_GPUDriverConfig');
