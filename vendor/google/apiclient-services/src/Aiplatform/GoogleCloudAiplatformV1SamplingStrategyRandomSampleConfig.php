<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SamplingStrategyRandomSampleConfig extends \Google\Model
{
  
  public $sampleRate;

  public function setSampleRate($sampleRate)
  {
    $this->sampleRate = $sampleRate;
  }
  public function getSampleRate()
  {
    return $this->sampleRate;
  }
}


class_alias(GoogleCloudAiplatformV1SamplingStrategyRandomSampleConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SamplingStrategyRandomSampleConfig');
