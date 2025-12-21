<?php


namespace Google\Service\PolicyTroubleshooter;

class GoogleCloudPolicytroubleshooterV1ExplainedPolicy extends \Google\Collection
{
  
  public const ACCESS_ACCESS_STATE_UNSPECIFIED = 'ACCESS_STATE_UNSPECIFIED';
  
  public const ACCESS_GRANTED = 'GRANTED';
  
  public const ACCESS_NOT_GRANTED = 'NOT_GRANTED';
  
  public const ACCESS_UNKNOWN_CONDITIONAL = 'UNKNOWN_CONDITIONAL';
  
  public const ACCESS_UNKNOWN_INFO_DENIED = 'UNKNOWN_INFO_DENIED';
  
  public const RELEVANCE_HEURISTIC_RELEVANCE_UNSPECIFIED = 'HEURISTIC_RELEVANCE_UNSPECIFIED';
  
  public const RELEVANCE_NORMAL = 'NORMAL';
  
  public const RELEVANCE_HIGH = 'HIGH';
  protected $collection_key = 'bindingExplanations';
  
  public $access;
  protected $bindingExplanationsType = GoogleCloudPolicytroubleshooterV1BindingExplanation::class;
  protected $bindingExplanationsDataType = 'array';
  
  public $fullResourceName;
  protected $policyType = GoogleIamV1Policy::class;
  protected $policyDataType = '';
  
  public $relevance;

  
  public function setAccess($access)
  {
    $this->access = $access;
  }
  
  public function getAccess()
  {
    return $this->access;
  }
  
  public function setBindingExplanations($bindingExplanations)
  {
    $this->bindingExplanations = $bindingExplanations;
  }
  
  public function getBindingExplanations()
  {
    return $this->bindingExplanations;
  }
  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
  
  public function setPolicy(GoogleIamV1Policy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setRelevance($relevance)
  {
    $this->relevance = $relevance;
  }
  
  public function getRelevance()
  {
    return $this->relevance;
  }
}


class_alias(GoogleCloudPolicytroubleshooterV1ExplainedPolicy::class, 'Google_Service_PolicyTroubleshooter_GoogleCloudPolicytroubleshooterV1ExplainedPolicy');
