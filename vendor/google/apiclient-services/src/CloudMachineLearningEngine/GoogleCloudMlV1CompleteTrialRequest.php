<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1CompleteTrialRequest extends \Google\Model
{
  protected $finalMeasurementType = GoogleCloudMlV1Measurement::class;
  protected $finalMeasurementDataType = '';
  
  public $infeasibleReason;
  
  public $trialInfeasible;

  
  public function setFinalMeasurement(GoogleCloudMlV1Measurement $finalMeasurement)
  {
    $this->finalMeasurement = $finalMeasurement;
  }
  
  public function getFinalMeasurement()
  {
    return $this->finalMeasurement;
  }
  
  public function setInfeasibleReason($infeasibleReason)
  {
    $this->infeasibleReason = $infeasibleReason;
  }
  
  public function getInfeasibleReason()
  {
    return $this->infeasibleReason;
  }
  
  public function setTrialInfeasible($trialInfeasible)
  {
    $this->trialInfeasible = $trialInfeasible;
  }
  
  public function getTrialInfeasible()
  {
    return $this->trialInfeasible;
  }
}


class_alias(GoogleCloudMlV1CompleteTrialRequest::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1CompleteTrialRequest');
