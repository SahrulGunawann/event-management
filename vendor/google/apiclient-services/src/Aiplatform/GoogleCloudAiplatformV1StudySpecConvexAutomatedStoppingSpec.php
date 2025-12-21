<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpecConvexAutomatedStoppingSpec extends \Google\Model
{
  
  public $learningRateParameterName;
  
  public $maxStepCount;
  
  public $minMeasurementCount;
  
  public $minStepCount;
  
  public $updateAllStoppedTrials;
  
  public $useElapsedDuration;

  
  public function setLearningRateParameterName($learningRateParameterName)
  {
    $this->learningRateParameterName = $learningRateParameterName;
  }
  
  public function getLearningRateParameterName()
  {
    return $this->learningRateParameterName;
  }
  
  public function setMaxStepCount($maxStepCount)
  {
    $this->maxStepCount = $maxStepCount;
  }
  
  public function getMaxStepCount()
  {
    return $this->maxStepCount;
  }
  
  public function setMinMeasurementCount($minMeasurementCount)
  {
    $this->minMeasurementCount = $minMeasurementCount;
  }
  
  public function getMinMeasurementCount()
  {
    return $this->minMeasurementCount;
  }
  
  public function setMinStepCount($minStepCount)
  {
    $this->minStepCount = $minStepCount;
  }
  
  public function getMinStepCount()
  {
    return $this->minStepCount;
  }
  
  public function setUpdateAllStoppedTrials($updateAllStoppedTrials)
  {
    $this->updateAllStoppedTrials = $updateAllStoppedTrials;
  }
  
  public function getUpdateAllStoppedTrials()
  {
    return $this->updateAllStoppedTrials;
  }
  
  public function setUseElapsedDuration($useElapsedDuration)
  {
    $this->useElapsedDuration = $useElapsedDuration;
  }
  
  public function getUseElapsedDuration()
  {
    return $this->useElapsedDuration;
  }
}


class_alias(GoogleCloudAiplatformV1StudySpecConvexAutomatedStoppingSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpecConvexAutomatedStoppingSpec');
