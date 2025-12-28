<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1RunTestCaseResponse extends \Google\Model
{
  protected $resultType = GoogleCloudDialogflowCxV3beta1TestCaseResult::class;
  protected $resultDataType = '';

  
  public function setResult(GoogleCloudDialogflowCxV3beta1TestCaseResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1RunTestCaseResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1RunTestCaseResponse');
