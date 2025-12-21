<?php


namespace Google\Service\Container;

class GPUDriverInstallationConfig extends \Google\Model
{
  
  public const GPU_DRIVER_VERSION_GPU_DRIVER_VERSION_UNSPECIFIED = 'GPU_DRIVER_VERSION_UNSPECIFIED';
  
  public const GPU_DRIVER_VERSION_INSTALLATION_DISABLED = 'INSTALLATION_DISABLED';
  
  public const GPU_DRIVER_VERSION_DEFAULT = 'DEFAULT';
  
  public const GPU_DRIVER_VERSION_LATEST = 'LATEST';
  
  public $gpuDriverVersion;

  
  public function setGpuDriverVersion($gpuDriverVersion)
  {
    $this->gpuDriverVersion = $gpuDriverVersion;
  }
  
  public function getGpuDriverVersion()
  {
    return $this->gpuDriverVersion;
  }
}


class_alias(GPUDriverInstallationConfig::class, 'Google_Service_Container_GPUDriverInstallationConfig');
