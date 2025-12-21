<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BigQueryRequestSetSamplingConfig extends \Google\Model
{
  
  public const SAMPLING_METHOD_SAMPLING_METHOD_UNSPECIFIED = 'SAMPLING_METHOD_UNSPECIFIED';
  
  public const SAMPLING_METHOD_RANDOM = 'RANDOM';
  
  public $samplingCount;
  
  public $samplingDuration;
  
  public $samplingMethod;

  
  public function setSamplingCount($samplingCount)
  {
    $this->samplingCount = $samplingCount;
  }
  
  public function getSamplingCount()
  {
    return $this->samplingCount;
  }
  
  public function setSamplingDuration($samplingDuration)
  {
    $this->samplingDuration = $samplingDuration;
  }
  
  public function getSamplingDuration()
  {
    return $this->samplingDuration;
  }
  
  public function setSamplingMethod($samplingMethod)
  {
    $this->samplingMethod = $samplingMethod;
  }
  
  public function getSamplingMethod()
  {
    return $this->samplingMethod;
  }
}


class_alias(GoogleCloudAiplatformV1BigQueryRequestSetSamplingConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BigQueryRequestSetSamplingConfig');
