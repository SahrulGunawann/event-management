<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResult extends \Google\Collection
{
  
  public const VERDICT_UNSPECIFIED = 'UNSPECIFIED';
  
  public const VERDICT_ALLOW = 'ALLOW';
  
  public const VERDICT_BLOCK = 'BLOCK';
  protected $collection_key = 'policyResults';
  protected $policyResultsType = GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResultPolicyEnforcementResult::class;
  protected $policyResultsDataType = 'array';
  
  public $verdict;

  
  public function setPolicyResults($policyResults)
  {
    $this->policyResults = $policyResults;
  }
  
  public function getPolicyResults()
  {
    return $this->policyResults;
  }
  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResult::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAssistAnswerCustomerPolicyEnforcementResult');
