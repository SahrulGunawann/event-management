<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SamplingStrategy extends \Google\Model
{
  protected $randomSampleConfigType = GoogleCloudAiplatformV1SamplingStrategyRandomSampleConfig::class;
  protected $randomSampleConfigDataType = '';

  
  public function setRandomSampleConfig(GoogleCloudAiplatformV1SamplingStrategyRandomSampleConfig $randomSampleConfig)
  {
    $this->randomSampleConfig = $randomSampleConfig;
  }
  
  public function getRandomSampleConfig()
  {
    return $this->randomSampleConfig;
  }
}


class_alias(GoogleCloudAiplatformV1SamplingStrategy::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SamplingStrategy');
