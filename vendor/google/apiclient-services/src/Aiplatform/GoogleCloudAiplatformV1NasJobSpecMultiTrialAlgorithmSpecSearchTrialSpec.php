<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecSearchTrialSpec extends \Google\Model
{
  
  public $maxFailedTrialCount;
  
  public $maxParallelTrialCount;
  
  public $maxTrialCount;
  protected $searchTrialJobSpecType = GoogleCloudAiplatformV1CustomJobSpec::class;
  protected $searchTrialJobSpecDataType = '';

  
  public function setMaxFailedTrialCount($maxFailedTrialCount)
  {
    $this->maxFailedTrialCount = $maxFailedTrialCount;
  }
  
  public function getMaxFailedTrialCount()
  {
    return $this->maxFailedTrialCount;
  }
  
  public function setMaxParallelTrialCount($maxParallelTrialCount)
  {
    $this->maxParallelTrialCount = $maxParallelTrialCount;
  }
  
  public function getMaxParallelTrialCount()
  {
    return $this->maxParallelTrialCount;
  }
  
  public function setMaxTrialCount($maxTrialCount)
  {
    $this->maxTrialCount = $maxTrialCount;
  }
  
  public function getMaxTrialCount()
  {
    return $this->maxTrialCount;
  }
  
  public function setSearchTrialJobSpec(GoogleCloudAiplatformV1CustomJobSpec $searchTrialJobSpec)
  {
    $this->searchTrialJobSpec = $searchTrialJobSpec;
  }
  
  public function getSearchTrialJobSpec()
  {
    return $this->searchTrialJobSpec;
  }
}


class_alias(GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecSearchTrialSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecSearchTrialSpec');
