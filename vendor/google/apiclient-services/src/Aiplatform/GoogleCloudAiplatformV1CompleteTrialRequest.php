<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CompleteTrialRequest extends \Google\Model
{
  protected $finalMeasurementType = GoogleCloudAiplatformV1Measurement::class;
  protected $finalMeasurementDataType = '';
  
  public $infeasibleReason;
  
  public $trialInfeasible;

  
  public function setFinalMeasurement(GoogleCloudAiplatformV1Measurement $finalMeasurement)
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


class_alias(GoogleCloudAiplatformV1CompleteTrialRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CompleteTrialRequest');
