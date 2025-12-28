<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AutoraterConfig extends \Google\Model
{
  
  public $autoraterModel;
  
  public $flipEnabled;
  protected $generationConfigType = GoogleCloudAiplatformV1GenerationConfig::class;
  protected $generationConfigDataType = '';
  
  public $samplingCount;

  
  public function setAutoraterModel($autoraterModel)
  {
    $this->autoraterModel = $autoraterModel;
  }
  
  public function getAutoraterModel()
  {
    return $this->autoraterModel;
  }
  
  public function setFlipEnabled($flipEnabled)
  {
    $this->flipEnabled = $flipEnabled;
  }
  
  public function getFlipEnabled()
  {
    return $this->flipEnabled;
  }
  
  public function setGenerationConfig(GoogleCloudAiplatformV1GenerationConfig $generationConfig)
  {
    $this->generationConfig = $generationConfig;
  }
  
  public function getGenerationConfig()
  {
    return $this->generationConfig;
  }
  
  public function setSamplingCount($samplingCount)
  {
    $this->samplingCount = $samplingCount;
  }
  
  public function getSamplingCount()
  {
    return $this->samplingCount;
  }
}


class_alias(GoogleCloudAiplatformV1AutoraterConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AutoraterConfig');
