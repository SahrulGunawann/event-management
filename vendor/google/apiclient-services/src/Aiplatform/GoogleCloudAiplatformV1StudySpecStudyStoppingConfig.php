<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpecStudyStoppingConfig extends \Google\Model
{
  
  public $maxDurationNoProgress;
  
  public $maxNumTrials;
  
  public $maxNumTrialsNoProgress;
  protected $maximumRuntimeConstraintType = GoogleCloudAiplatformV1StudyTimeConstraint::class;
  protected $maximumRuntimeConstraintDataType = '';
  
  public $minNumTrials;
  protected $minimumRuntimeConstraintType = GoogleCloudAiplatformV1StudyTimeConstraint::class;
  protected $minimumRuntimeConstraintDataType = '';
  
  public $shouldStopAsap;

  
  public function setMaxDurationNoProgress($maxDurationNoProgress)
  {
    $this->maxDurationNoProgress = $maxDurationNoProgress;
  }
  
  public function getMaxDurationNoProgress()
  {
    return $this->maxDurationNoProgress;
  }
  
  public function setMaxNumTrials($maxNumTrials)
  {
    $this->maxNumTrials = $maxNumTrials;
  }
  
  public function getMaxNumTrials()
  {
    return $this->maxNumTrials;
  }
  
  public function setMaxNumTrialsNoProgress($maxNumTrialsNoProgress)
  {
    $this->maxNumTrialsNoProgress = $maxNumTrialsNoProgress;
  }
  
  public function getMaxNumTrialsNoProgress()
  {
    return $this->maxNumTrialsNoProgress;
  }
  
  public function setMaximumRuntimeConstraint(GoogleCloudAiplatformV1StudyTimeConstraint $maximumRuntimeConstraint)
  {
    $this->maximumRuntimeConstraint = $maximumRuntimeConstraint;
  }
  
  public function getMaximumRuntimeConstraint()
  {
    return $this->maximumRuntimeConstraint;
  }
  
  public function setMinNumTrials($minNumTrials)
  {
    $this->minNumTrials = $minNumTrials;
  }
  
  public function getMinNumTrials()
  {
    return $this->minNumTrials;
  }
  
  public function setMinimumRuntimeConstraint(GoogleCloudAiplatformV1StudyTimeConstraint $minimumRuntimeConstraint)
  {
    $this->minimumRuntimeConstraint = $minimumRuntimeConstraint;
  }
  
  public function getMinimumRuntimeConstraint()
  {
    return $this->minimumRuntimeConstraint;
  }
  
  public function setShouldStopAsap($shouldStopAsap)
  {
    $this->shouldStopAsap = $shouldStopAsap;
  }
  
  public function getShouldStopAsap()
  {
    return $this->shouldStopAsap;
  }
}


class_alias(GoogleCloudAiplatformV1StudySpecStudyStoppingConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpecStudyStoppingConfig');
