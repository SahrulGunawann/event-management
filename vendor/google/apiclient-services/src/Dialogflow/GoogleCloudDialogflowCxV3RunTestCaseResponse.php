<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3RunTestCaseResponse extends \Google\Model
{
  protected $resultType = GoogleCloudDialogflowCxV3TestCaseResult::class;
  protected $resultDataType = '';

  
  public function setResult(GoogleCloudDialogflowCxV3TestCaseResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(GoogleCloudDialogflowCxV3RunTestCaseResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3RunTestCaseResponse');
