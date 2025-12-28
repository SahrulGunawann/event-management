<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureOnlineStoreBigtableAutoScaling extends \Google\Model
{
  
  public $cpuUtilizationTarget;
  
  public $maxNodeCount;
  
  public $minNodeCount;

  
  public function setCpuUtilizationTarget($cpuUtilizationTarget)
  {
    $this->cpuUtilizationTarget = $cpuUtilizationTarget;
  }
  
  public function getCpuUtilizationTarget()
  {
    return $this->cpuUtilizationTarget;
  }
  
  public function setMaxNodeCount($maxNodeCount)
  {
    $this->maxNodeCount = $maxNodeCount;
  }
  
  public function getMaxNodeCount()
  {
    return $this->maxNodeCount;
  }
  
  public function setMinNodeCount($minNodeCount)
  {
    $this->minNodeCount = $minNodeCount;
  }
  
  public function getMinNodeCount()
  {
    return $this->minNodeCount;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureOnlineStoreBigtableAutoScaling::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureOnlineStoreBigtableAutoScaling');
