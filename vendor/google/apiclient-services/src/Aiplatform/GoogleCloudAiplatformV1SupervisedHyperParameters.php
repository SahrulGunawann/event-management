<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SupervisedHyperParameters extends \Google\Model
{
  
  public const ADAPTER_SIZE_ADAPTER_SIZE_UNSPECIFIED = 'ADAPTER_SIZE_UNSPECIFIED';
  
  public const ADAPTER_SIZE_ADAPTER_SIZE_ONE = 'ADAPTER_SIZE_ONE';
  
  public const ADAPTER_SIZE_ADAPTER_SIZE_TWO = 'ADAPTER_SIZE_TWO';
  
  public const ADAPTER_SIZE_ADAPTER_SIZE_FOUR = 'ADAPTER_SIZE_FOUR';
  
  public const ADAPTER_SIZE_ADAPTER_SIZE_EIGHT = 'ADAPTER_SIZE_EIGHT';
  
  public const ADAPTER_SIZE_ADAPTER_SIZE_SIXTEEN = 'ADAPTER_SIZE_SIXTEEN';
  
  public const ADAPTER_SIZE_ADAPTER_SIZE_THIRTY_TWO = 'ADAPTER_SIZE_THIRTY_TWO';
  
  public $adapterSize;
  
  public $epochCount;
  
  public $learningRateMultiplier;

  
  public function setAdapterSize($adapterSize)
  {
    $this->adapterSize = $adapterSize;
  }
  
  public function getAdapterSize()
  {
    return $this->adapterSize;
  }
  
  public function setEpochCount($epochCount)
  {
    $this->epochCount = $epochCount;
  }
  
  public function getEpochCount()
  {
    return $this->epochCount;
  }
  public function setLearningRateMultiplier($learningRateMultiplier)
  {
    $this->learningRateMultiplier = $learningRateMultiplier;
  }
  public function getLearningRateMultiplier()
  {
    return $this->learningRateMultiplier;
  }
}


class_alias(GoogleCloudAiplatformV1SupervisedHyperParameters::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SupervisedHyperParameters');
