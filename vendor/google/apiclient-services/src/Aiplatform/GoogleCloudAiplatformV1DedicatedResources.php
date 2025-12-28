<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DedicatedResources extends \Google\Collection
{
  protected $collection_key = 'autoscalingMetricSpecs';
  protected $autoscalingMetricSpecsType = GoogleCloudAiplatformV1AutoscalingMetricSpec::class;
  protected $autoscalingMetricSpecsDataType = 'array';
  protected $machineSpecType = GoogleCloudAiplatformV1MachineSpec::class;
  protected $machineSpecDataType = '';
  
  public $maxReplicaCount;
  
  public $minReplicaCount;
  
  public $requiredReplicaCount;
  
  public $spot;

  
  public function setAutoscalingMetricSpecs($autoscalingMetricSpecs)
  {
    $this->autoscalingMetricSpecs = $autoscalingMetricSpecs;
  }
  
  public function getAutoscalingMetricSpecs()
  {
    return $this->autoscalingMetricSpecs;
  }
  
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
  
  public function setMinReplicaCount($minReplicaCount)
  {
    $this->minReplicaCount = $minReplicaCount;
  }
  
  public function getMinReplicaCount()
  {
    return $this->minReplicaCount;
  }
  
  public function setRequiredReplicaCount($requiredReplicaCount)
  {
    $this->requiredReplicaCount = $requiredReplicaCount;
  }
  
  public function getRequiredReplicaCount()
  {
    return $this->requiredReplicaCount;
  }
  
  public function setSpot($spot)
  {
    $this->spot = $spot;
  }
  
  public function getSpot()
  {
    return $this->spot;
  }
}


class_alias(GoogleCloudAiplatformV1DedicatedResources::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DedicatedResources');
