<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1TestError extends \Google\Model
{
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';
  
  public $testCase;
  
  public $testTime;

  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTestCase($testCase)
  {
    $this->testCase = $testCase;
  }
  
  public function getTestCase()
  {
    return $this->testCase;
  }
  
  public function setTestTime($testTime)
  {
    $this->testTime = $testTime;
  }
  
  public function getTestTime()
  {
    return $this->testTime;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1TestError::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1TestError');
