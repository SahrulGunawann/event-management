<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSDockerFormat extends \Google\Model
{
  public const CPU_ARCHITECTURE_CPU_ARCHITECTURE_UNSPECIFIED = 'CPU_ARCHITECTURE_UNSPECIFIED';
  public const CPU_ARCHITECTURE_CPU_ARCHITECTURE_X86_64 = 'CPU_ARCHITECTURE_X86_64';
  public const GPU_ARCHITECTURE_GPU_ARCHITECTURE_UNSPECIFIED = 'GPU_ARCHITECTURE_UNSPECIFIED';
  public const GPU_ARCHITECTURE_GPU_ARCHITECTURE_NVIDIA = 'GPU_ARCHITECTURE_NVIDIA';
  
  public $cpuArchitecture;
  
  public $gpuArchitecture;

  
  public function setCpuArchitecture($cpuArchitecture)
  {
    $this->cpuArchitecture = $cpuArchitecture;
  }
  
  public function getCpuArchitecture()
  {
    return $this->cpuArchitecture;
  }
  
  public function setGpuArchitecture($gpuArchitecture)
  {
    $this->gpuArchitecture = $gpuArchitecture;
  }
  
  public function getGpuArchitecture()
  {
    return $this->gpuArchitecture;
  }
}


class_alias(XPSDockerFormat::class, 'Google_Service_CloudNaturalLanguage_XPSDockerFormat');
