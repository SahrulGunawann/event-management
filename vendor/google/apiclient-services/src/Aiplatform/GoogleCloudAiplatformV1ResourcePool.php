<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ResourcePool extends \Google\Model
{
  protected $autoscalingSpecType = GoogleCloudAiplatformV1ResourcePoolAutoscalingSpec::class;
  protected $autoscalingSpecDataType = '';
  protected $diskSpecType = GoogleCloudAiplatformV1DiskSpec::class;
  protected $diskSpecDataType = '';
  
  public $id;
  protected $machineSpecType = GoogleCloudAiplatformV1MachineSpec::class;
  protected $machineSpecDataType = '';
  
  public $replicaCount;
  
  public $usedReplicaCount;

  
  public function setAutoscalingSpec(GoogleCloudAiplatformV1ResourcePoolAutoscalingSpec $autoscalingSpec)
  {
    $this->autoscalingSpec = $autoscalingSpec;
  }
  
  public function getAutoscalingSpec()
  {
    return $this->autoscalingSpec;
  }
  
  public function setDiskSpec(GoogleCloudAiplatformV1DiskSpec $diskSpec)
  {
    $this->diskSpec = $diskSpec;
  }
  
  public function getDiskSpec()
  {
    return $this->diskSpec;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMachineSpec(GoogleCloudAiplatformV1MachineSpec $machineSpec)
  {
    $this->machineSpec = $machineSpec;
  }
  
  public function getMachineSpec()
  {
    return $this->machineSpec;
  }
  
  public function setReplicaCount($replicaCount)
  {
    $this->replicaCount = $replicaCount;
  }
  
  public function getReplicaCount()
  {
    return $this->replicaCount;
  }
  
  public function setUsedReplicaCount($usedReplicaCount)
  {
    $this->usedReplicaCount = $usedReplicaCount;
  }
  
  public function getUsedReplicaCount()
  {
    return $this->usedReplicaCount;
  }
}


class_alias(GoogleCloudAiplatformV1ResourcePool::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ResourcePool');
