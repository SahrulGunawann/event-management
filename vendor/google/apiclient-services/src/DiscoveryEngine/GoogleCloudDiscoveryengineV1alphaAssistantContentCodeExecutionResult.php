<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAssistantContentCodeExecutionResult extends \Google\Model
{
  
  public const OUTCOME_OUTCOME_UNSPECIFIED = 'OUTCOME_UNSPECIFIED';
  
  public const OUTCOME_OUTCOME_OK = 'OUTCOME_OK';
  
  public const OUTCOME_OUTCOME_FAILED = 'OUTCOME_FAILED';
  
  public const OUTCOME_OUTCOME_DEADLINE_EXCEEDED = 'OUTCOME_DEADLINE_EXCEEDED';
  
  public $outcome;
  
  public $output;

  
  public function setOutcome($outcome)
  {
    $this->outcome = $outcome;
  }
  
  public function getOutcome()
  {
    return $this->outcome;
  }
  
  public function setOutput($output)
  {
    $this->output = $output;
  }
  
  public function getOutput()
  {
    return $this->output;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAssistantContentCodeExecutionResult::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAssistantContentCodeExecutionResult');
