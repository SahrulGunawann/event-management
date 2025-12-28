<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TunedModelCheckpoint extends \Google\Model
{
  
  public $checkpointId;
  
  public $endpoint;
  
  public $epoch;
  
  public $step;

  
  public function setCheckpointId($checkpointId)
  {
    $this->checkpointId = $checkpointId;
  }
  
  public function getCheckpointId()
  {
    return $this->checkpointId;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setEpoch($epoch)
  {
    $this->epoch = $epoch;
  }
  
  public function getEpoch()
  {
    return $this->epoch;
  }
  
  public function setStep($step)
  {
    $this->step = $step;
  }
  
  public function getStep()
  {
    return $this->step;
  }
}


class_alias(GoogleCloudAiplatformV1TunedModelCheckpoint::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TunedModelCheckpoint');
