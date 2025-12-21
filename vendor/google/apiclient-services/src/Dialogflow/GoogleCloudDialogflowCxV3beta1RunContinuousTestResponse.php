<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1RunContinuousTestResponse extends \Google\Model
{
  protected $continuousTestResultType = GoogleCloudDialogflowCxV3beta1ContinuousTestResult::class;
  protected $continuousTestResultDataType = '';

  
  public function setContinuousTestResult(GoogleCloudDialogflowCxV3beta1ContinuousTestResult $continuousTestResult)
  {
    $this->continuousTestResult = $continuousTestResult;
  }
  
  public function getContinuousTestResult()
  {
    return $this->continuousTestResult;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1RunContinuousTestResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1RunContinuousTestResponse');
