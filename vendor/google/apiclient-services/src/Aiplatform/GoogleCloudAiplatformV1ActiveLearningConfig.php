<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ActiveLearningConfig extends \Google\Model
{
  
  public $maxDataItemCount;
  
  public $maxDataItemPercentage;
  protected $sampleConfigType = GoogleCloudAiplatformV1SampleConfig::class;
  protected $sampleConfigDataType = '';
  protected $trainingConfigType = GoogleCloudAiplatformV1TrainingConfig::class;
  protected $trainingConfigDataType = '';

  
  public function setMaxDataItemCount($maxDataItemCount)
  {
    $this->maxDataItemCount = $maxDataItemCount;
  }
  
  public function getMaxDataItemCount()
  {
    return $this->maxDataItemCount;
  }
  
  public function setMaxDataItemPercentage($maxDataItemPercentage)
  {
    $this->maxDataItemPercentage = $maxDataItemPercentage;
  }
  
  public function getMaxDataItemPercentage()
  {
    return $this->maxDataItemPercentage;
  }
  
  public function setSampleConfig(GoogleCloudAiplatformV1SampleConfig $sampleConfig)
  {
    $this->sampleConfig = $sampleConfig;
  }
  
  public function getSampleConfig()
  {
    return $this->sampleConfig;
  }
  
  public function setTrainingConfig(GoogleCloudAiplatformV1TrainingConfig $trainingConfig)
  {
    $this->trainingConfig = $trainingConfig;
  }
  
  public function getTrainingConfig()
  {
    return $this->trainingConfig;
  }
}


class_alias(GoogleCloudAiplatformV1ActiveLearningConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ActiveLearningConfig');
