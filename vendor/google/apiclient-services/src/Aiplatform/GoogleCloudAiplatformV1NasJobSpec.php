<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NasJobSpec extends \Google\Model
{
  protected $multiTrialAlgorithmSpecType = GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpec::class;
  protected $multiTrialAlgorithmSpecDataType = '';
  
  public $resumeNasJobId;
  
  public $searchSpaceSpec;

  
  public function setMultiTrialAlgorithmSpec(GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpec $multiTrialAlgorithmSpec)
  {
    $this->multiTrialAlgorithmSpec = $multiTrialAlgorithmSpec;
  }
  
  public function getMultiTrialAlgorithmSpec()
  {
    return $this->multiTrialAlgorithmSpec;
  }
  
  public function setResumeNasJobId($resumeNasJobId)
  {
    $this->resumeNasJobId = $resumeNasJobId;
  }
  
  public function getResumeNasJobId()
  {
    return $this->resumeNasJobId;
  }
  
  public function setSearchSpaceSpec($searchSpaceSpec)
  {
    $this->searchSpaceSpec = $searchSpaceSpec;
  }
  
  public function getSearchSpaceSpec()
  {
    return $this->searchSpaceSpec;
  }
}


class_alias(GoogleCloudAiplatformV1NasJobSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NasJobSpec');
