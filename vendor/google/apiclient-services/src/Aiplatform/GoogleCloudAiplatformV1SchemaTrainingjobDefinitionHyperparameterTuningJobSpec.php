<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionHyperparameterTuningJobSpec extends \Google\Model
{
  
  public $maxFailedTrialCount;
  
  public $maxTrialCount;
  
  public $parallelTrialCount;
  protected $studySpecType = GoogleCloudAiplatformV1StudySpec::class;
  protected $studySpecDataType = '';
  protected $trialJobSpecType = GoogleCloudAiplatformV1CustomJobSpec::class;
  protected $trialJobSpecDataType = '';

  
  public function setMaxFailedTrialCount($maxFailedTrialCount)
  {
    $this->maxFailedTrialCount = $maxFailedTrialCount;
  }
  
  public function getMaxFailedTrialCount()
  {
    return $this->maxFailedTrialCount;
  }
  
  public function setMaxTrialCount($maxTrialCount)
  {
    $this->maxTrialCount = $maxTrialCount;
  }
  
  public function getMaxTrialCount()
  {
    return $this->maxTrialCount;
  }
  
  public function setParallelTrialCount($parallelTrialCount)
  {
    $this->parallelTrialCount = $parallelTrialCount;
  }
  
  public function getParallelTrialCount()
  {
    return $this->parallelTrialCount;
  }
  
  public function setStudySpec(GoogleCloudAiplatformV1StudySpec $studySpec)
  {
    $this->studySpec = $studySpec;
  }
  
  public function getStudySpec()
  {
    return $this->studySpec;
  }
  
  public function setTrialJobSpec(GoogleCloudAiplatformV1CustomJobSpec $trialJobSpec)
  {
    $this->trialJobSpec = $trialJobSpec;
  }
  
  public function getTrialJobSpec()
  {
    return $this->trialJobSpec;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionHyperparameterTuningJobSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionHyperparameterTuningJobSpec');
