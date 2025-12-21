<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1TraceSamplingConfig extends \Google\Model
{
  
  public const SAMPLER_SAMPLER_UNSPECIFIED = 'SAMPLER_UNSPECIFIED';
  
  public const SAMPLER_OFF = 'OFF';
  
  public const SAMPLER_PROBABILITY = 'PROBABILITY';
  
  public $sampler;
  
  public $samplingRate;

  
  public function setSampler($sampler)
  {
    $this->sampler = $sampler;
  }
  
  public function getSampler()
  {
    return $this->sampler;
  }
  
  public function setSamplingRate($samplingRate)
  {
    $this->samplingRate = $samplingRate;
  }
  
  public function getSamplingRate()
  {
    return $this->samplingRate;
  }
}


class_alias(GoogleCloudApigeeV1TraceSamplingConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1TraceSamplingConfig');
