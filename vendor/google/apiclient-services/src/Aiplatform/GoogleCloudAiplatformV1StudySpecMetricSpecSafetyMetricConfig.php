<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpecMetricSpecSafetyMetricConfig extends \Google\Model
{
  
  public $desiredMinSafeTrialsFraction;
  
  public $safetyThreshold;

  public function setDesiredMinSafeTrialsFraction($desiredMinSafeTrialsFraction)
  {
    $this->desiredMinSafeTrialsFraction = $desiredMinSafeTrialsFraction;
  }
  public function getDesiredMinSafeTrialsFraction()
  {
    return $this->desiredMinSafeTrialsFraction;
  }
  public function setSafetyThreshold($safetyThreshold)
  {
    $this->safetyThreshold = $safetyThreshold;
  }
  public function getSafetyThreshold()
  {
    return $this->safetyThreshold;
  }
}


class_alias(GoogleCloudAiplatformV1StudySpecMetricSpecSafetyMetricConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpecMetricSpecSafetyMetricConfig');
