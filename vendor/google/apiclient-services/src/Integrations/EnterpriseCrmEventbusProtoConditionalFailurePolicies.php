<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoConditionalFailurePolicies extends \Google\Collection
{
  protected $collection_key = 'failurePolicies';
  protected $defaultFailurePolicyType = EnterpriseCrmEventbusProtoFailurePolicy::class;
  protected $defaultFailurePolicyDataType = '';
  protected $failurePoliciesType = EnterpriseCrmEventbusProtoFailurePolicy::class;
  protected $failurePoliciesDataType = 'array';

  
  public function setDefaultFailurePolicy(EnterpriseCrmEventbusProtoFailurePolicy $defaultFailurePolicy)
  {
    $this->defaultFailurePolicy = $defaultFailurePolicy;
  }
  
  public function getDefaultFailurePolicy()
  {
    return $this->defaultFailurePolicy;
  }
  
  public function setFailurePolicies($failurePolicies)
  {
    $this->failurePolicies = $failurePolicies;
  }
  
  public function getFailurePolicies()
  {
    return $this->failurePolicies;
  }
}


class_alias(EnterpriseCrmEventbusProtoConditionalFailurePolicies::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoConditionalFailurePolicies');
