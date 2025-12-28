<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1TestCaseResult extends \Google\Collection
{
  
  public const TEST_RESULT_TEST_RESULT_UNSPECIFIED = 'TEST_RESULT_UNSPECIFIED';
  
  public const TEST_RESULT_PASSED = 'PASSED';
  
  public const TEST_RESULT_FAILED = 'FAILED';
  protected $collection_key = 'conversationTurns';
  protected $conversationTurnsType = GoogleCloudDialogflowCxV3beta1ConversationTurn::class;
  protected $conversationTurnsDataType = 'array';
  
  public $environment;
  
  public $name;
  
  public $testResult;
  
  public $testTime;

  
  public function setConversationTurns($conversationTurns)
  {
    $this->conversationTurns = $conversationTurns;
  }
  
  public function getConversationTurns()
  {
    return $this->conversationTurns;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTestResult($testResult)
  {
    $this->testResult = $testResult;
  }
  
  public function getTestResult()
  {
    return $this->testResult;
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


class_alias(GoogleCloudDialogflowCxV3beta1TestCaseResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1TestCaseResult');
