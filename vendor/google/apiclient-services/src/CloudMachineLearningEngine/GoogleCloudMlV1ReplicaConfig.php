<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ReplicaConfig extends \Google\Collection
{
  protected $collection_key = 'containerCommand';
  protected $acceleratorConfigType = GoogleCloudMlV1AcceleratorConfig::class;
  protected $acceleratorConfigDataType = '';
  
  public $containerArgs;
  
  public $containerCommand;
  protected $diskConfigType = GoogleCloudMlV1DiskConfig::class;
  protected $diskConfigDataType = '';
  
  public $imageUri;
  
  public $tpuTfVersion;

  
  public function setAcceleratorConfig(GoogleCloudMlV1AcceleratorConfig $acceleratorConfig)
  {
    $this->acceleratorConfig = $acceleratorConfig;
  }
  
  public function getAcceleratorConfig()
  {
    return $this->acceleratorConfig;
  }
  
  public function setContainerArgs($containerArgs)
  {
    $this->containerArgs = $containerArgs;
  }
  
  public function getContainerArgs()
  {
    return $this->containerArgs;
  }
  
  public function setContainerCommand($containerCommand)
  {
    $this->containerCommand = $containerCommand;
  }
  
  public function getContainerCommand()
  {
    return $this->containerCommand;
  }
  
  public function setDiskConfig(GoogleCloudMlV1DiskConfig $diskConfig)
  {
    $this->diskConfig = $diskConfig;
  }
  
  public function getDiskConfig()
  {
    return $this->diskConfig;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setTpuTfVersion($tpuTfVersion)
  {
    $this->tpuTfVersion = $tpuTfVersion;
  }
  
  public function getTpuTfVersion()
  {
    return $this->tpuTfVersion;
  }
}


class_alias(GoogleCloudMlV1ReplicaConfig::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ReplicaConfig');
