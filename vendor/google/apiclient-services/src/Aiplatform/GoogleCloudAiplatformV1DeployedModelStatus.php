<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployedModelStatus extends \Google\Model
{
  
  public $availableReplicaCount;
  
  public $lastUpdateTime;
  
  public $message;

  
  public function setAvailableReplicaCount($availableReplicaCount)
  {
    $this->availableReplicaCount = $availableReplicaCount;
  }
  
  public function getAvailableReplicaCount()
  {
    return $this->availableReplicaCount;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(GoogleCloudAiplatformV1DeployedModelStatus::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployedModelStatus');
