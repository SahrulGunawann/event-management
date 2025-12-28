<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3TestCaseError extends \Google\Model
{
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';
  protected $testCaseType = GoogleCloudDialogflowCxV3TestCase::class;
  protected $testCaseDataType = '';

  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTestCase(GoogleCloudDialogflowCxV3TestCase $testCase)
  {
    $this->testCase = $testCase;
  }
  
  public function getTestCase()
  {
    return $this->testCase;
  }
}


class_alias(GoogleCloudDialogflowCxV3TestCaseError::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3TestCaseError');
