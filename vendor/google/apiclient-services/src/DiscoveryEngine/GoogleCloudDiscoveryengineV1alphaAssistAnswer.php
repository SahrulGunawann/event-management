<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAssistAnswer extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_SKIPPED = 'SKIPPED';
  protected $collection_key = 'replies';
  
  public $assistSkippedReasons;
  protected $customerPolicyEnforcementResultType = GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResult::class;
  protected $customerPolicyEnforcementResultDataType = '';
  
  public $name;
  protected $repliesType = GoogleCloudDiscoveryengineV1alphaAssistAnswerReply::class;
  protected $repliesDataType = 'array';
  
  public $state;

  
  public function setAssistSkippedReasons($assistSkippedReasons)
  {
    $this->assistSkippedReasons = $assistSkippedReasons;
  }
  
  public function getAssistSkippedReasons()
  {
    return $this->assistSkippedReasons;
  }
  
  public function setCustomerPolicyEnforcementResult(GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResult $customerPolicyEnforcementResult)
  {
    $this->customerPolicyEnforcementResult = $customerPolicyEnforcementResult;
  }
  
  public function getCustomerPolicyEnforcementResult()
  {
    return $this->customerPolicyEnforcementResult;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReplies($replies)
  {
    $this->replies = $replies;
  }
  
  public function getReplies()
  {
    return $this->replies;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAssistAnswer::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAssistAnswer');
