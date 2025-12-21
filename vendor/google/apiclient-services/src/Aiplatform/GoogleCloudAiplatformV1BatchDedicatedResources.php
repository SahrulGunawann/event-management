<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchDedicatedResources extends \Google\Model
{
  protected $machineSpecType = GoogleCloudAiplatformV1MachineSpec::class;
  protected $machineSpecDataType = '';
  
  public $maxReplicaCount;
  
  public $startingReplicaCount;

  
  public function setMachineSpec(GoogleCloudAiplatformV1MachineSpec $machineSpec)
  {
    $this->machineSpec = $machineSpec;
  }
  
  public function getMachineSpec()
  {
    return $this->machineSpec;
  }
  
  public function setMaxReplicaCount($maxReplicaCount)
  {
    $this->maxReplicaCount = $maxReplicaCount;
  }
  
  public function getMaxReplicaCount()
  {
    return $this->maxReplicaCount;
  }
  
  public function setStartingReplicaCount($startingReplicaCount)
  {
    $this->startingReplicaCount = $startingReplicaCount;
  }
  
  public function getStartingReplicaCount()
  {
    return $this->startingReplicaCount;
  }
}


class_alias(GoogleCloudAiplatformV1BatchDedicatedResources::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchDedicatedResources');
