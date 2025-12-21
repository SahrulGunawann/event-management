<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TunedModelRef extends \Google\Model
{
  
  public $pipelineJob;
  
  public $tunedModel;
  
  public $tuningJob;

  
  public function setPipelineJob($pipelineJob)
  {
    $this->pipelineJob = $pipelineJob;
  }
  
  public function getPipelineJob()
  {
    return $this->pipelineJob;
  }
  
  public function setTunedModel($tunedModel)
  {
    $this->tunedModel = $tunedModel;
  }
  
  public function getTunedModel()
  {
    return $this->tunedModel;
  }
  
  public function setTuningJob($tuningJob)
  {
    $this->tuningJob = $tuningJob;
  }
  
  public function getTuningJob()
  {
    return $this->tuningJob;
  }
}


class_alias(GoogleCloudAiplatformV1TunedModelRef::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TunedModelRef');
