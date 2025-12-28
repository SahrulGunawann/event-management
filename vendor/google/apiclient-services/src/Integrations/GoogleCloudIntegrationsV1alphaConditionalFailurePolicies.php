<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaConditionalFailurePolicies extends \Google\Collection
{
  protected $collection_key = 'failurePolicies';
  protected $defaultFailurePolicyType = GoogleCloudIntegrationsV1alphaFailurePolicy::class;
  protected $defaultFailurePolicyDataType = '';
  protected $failurePoliciesType = GoogleCloudIntegrationsV1alphaFailurePolicy::class;
  protected $failurePoliciesDataType = 'array';

  
  public function setDefaultFailurePolicy(GoogleCloudIntegrationsV1alphaFailurePolicy $defaultFailurePolicy)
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


class_alias(GoogleCloudIntegrationsV1alphaConditionalFailurePolicies::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaConditionalFailurePolicies');
