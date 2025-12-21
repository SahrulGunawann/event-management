<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SampleConfig extends \Google\Model
{
  
  public const SAMPLE_STRATEGY_SAMPLE_STRATEGY_UNSPECIFIED = 'SAMPLE_STRATEGY_UNSPECIFIED';
  
  public const SAMPLE_STRATEGY_UNCERTAINTY = 'UNCERTAINTY';
  
  public $followingBatchSamplePercentage;
  
  public $initialBatchSamplePercentage;
  
  public $sampleStrategy;

  
  public function setFollowingBatchSamplePercentage($followingBatchSamplePercentage)
  {
    $this->followingBatchSamplePercentage = $followingBatchSamplePercentage;
  }
  
  public function getFollowingBatchSamplePercentage()
  {
    return $this->followingBatchSamplePercentage;
  }
  
  public function setInitialBatchSamplePercentage($initialBatchSamplePercentage)
  {
    $this->initialBatchSamplePercentage = $initialBatchSamplePercentage;
  }
  
  public function getInitialBatchSamplePercentage()
  {
    return $this->initialBatchSamplePercentage;
  }
  
  public function setSampleStrategy($sampleStrategy)
  {
    $this->sampleStrategy = $sampleStrategy;
  }
  
  public function getSampleStrategy()
  {
    return $this->sampleStrategy;
  }
}


class_alias(GoogleCloudAiplatformV1SampleConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SampleConfig');
