<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecTrainTrialSpec extends \Google\Model
{
  
  public $frequency;
  
  public $maxParallelTrialCount;
  protected $trainTrialJobSpecType = GoogleCloudAiplatformV1CustomJobSpec::class;
  protected $trainTrialJobSpecDataType = '';

  
  public function setFrequency($frequency)
  {
    $this->frequency = $frequency;
  }
  
  public function getFrequency()
  {
    return $this->frequency;
  }
  
  public function setMaxParallelTrialCount($maxParallelTrialCount)
  {
    $this->maxParallelTrialCount = $maxParallelTrialCount;
  }
  
  public function getMaxParallelTrialCount()
  {
    return $this->maxParallelTrialCount;
  }
  
  public function setTrainTrialJobSpec(GoogleCloudAiplatformV1CustomJobSpec $trainTrialJobSpec)
  {
    $this->trainTrialJobSpec = $trainTrialJobSpec;
  }
  
  public function getTrainTrialJobSpec()
  {
    return $this->trainTrialJobSpec;
  }
}


class_alias(GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecTrainTrialSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecTrainTrialSpec');
