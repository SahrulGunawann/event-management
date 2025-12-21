<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ResourcesConsumed extends \Google\Model
{
  
  public $replicaHours;

  public function setReplicaHours($replicaHours)
  {
    $this->replicaHours = $replicaHours;
  }
  public function getReplicaHours()
  {
    return $this->replicaHours;
  }
}


class_alias(GoogleCloudAiplatformV1ResourcesConsumed::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ResourcesConsumed');
