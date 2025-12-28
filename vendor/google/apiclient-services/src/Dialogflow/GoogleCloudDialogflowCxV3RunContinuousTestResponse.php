<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3RunContinuousTestResponse extends \Google\Model
{
  protected $continuousTestResultType = GoogleCloudDialogflowCxV3ContinuousTestResult::class;
  protected $continuousTestResultDataType = '';

  
  public function setContinuousTestResult(GoogleCloudDialogflowCxV3ContinuousTestResult $continuousTestResult)
  {
    $this->continuousTestResult = $continuousTestResult;
  }
  
  public function getContinuousTestResult()
  {
    return $this->continuousTestResult;
  }
}


class_alias(GoogleCloudDialogflowCxV3RunContinuousTestResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3RunContinuousTestResponse');
