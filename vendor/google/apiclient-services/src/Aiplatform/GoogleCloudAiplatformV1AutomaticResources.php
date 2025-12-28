<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AutomaticResources extends \Google\Model
{
  
  public $maxReplicaCount;
  
  public $minReplicaCount;

  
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
}


class_alias(GoogleCloudAiplatformV1AutomaticResources::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AutomaticResources');
