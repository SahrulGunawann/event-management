<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1TestCaseError extends \Google\Model
{
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';
  protected $testCaseType = GoogleCloudDialogflowCxV3beta1TestCase::class;
  protected $testCaseDataType = '';

  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTestCase(GoogleCloudDialogflowCxV3beta1TestCase $testCase)
  {
    $this->testCase = $testCase;
  }
  
  public function getTestCase()
  {
    return $this->testCase;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1TestCaseError::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1TestCaseError');
