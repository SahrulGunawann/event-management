<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionHyperparameterTuningJobMetadata extends \Google\Model
{
  
  public $backingHyperparameterTuningJob;
  
  public $bestTrialBackingCustomJob;

  
  public function setBackingHyperparameterTuningJob($backingHyperparameterTuningJob)
  {
    $this->backingHyperparameterTuningJob = $backingHyperparameterTuningJob;
  }
  
  public function getBackingHyperparameterTuningJob()
  {
    return $this->backingHyperparameterTuningJob;
  }
  
  public function setBestTrialBackingCustomJob($bestTrialBackingCustomJob)
  {
    $this->bestTrialBackingCustomJob = $bestTrialBackingCustomJob;
  }
  
  public function getBestTrialBackingCustomJob()
  {
    return $this->bestTrialBackingCustomJob;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionHyperparameterTuningJobMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionHyperparameterTuningJobMetadata');
