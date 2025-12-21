<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRunEvaluationConfigAutoraterConfig extends \Google\Model
{
  
  public $autoraterModel;
  protected $generationConfigType = GoogleCloudAiplatformV1GenerationConfig::class;
  protected $generationConfigDataType = '';
  
  public $sampleCount;

  
  public function setAutoraterModel($autoraterModel)
  {
    $this->autoraterModel = $autoraterModel;
  }
  
  public function getAutoraterModel()
  {
    return $this->autoraterModel;
  }
  
  public function setGenerationConfig(GoogleCloudAiplatformV1GenerationConfig $generationConfig)
  {
    $this->generationConfig = $generationConfig;
  }
  
  public function getGenerationConfig()
  {
    return $this->generationConfig;
  }
  
  public function setSampleCount($sampleCount)
  {
    $this->sampleCount = $sampleCount;
  }
  
  public function getSampleCount()
  {
    return $this->sampleCount;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationRunEvaluationConfigAutoraterConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRunEvaluationConfigAutoraterConfig');
