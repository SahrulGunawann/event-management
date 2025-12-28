<?php


namespace Google\Service\CloudAsset;

class BatchGetEffectiveIamPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'policyResults';
  protected $policyResultsType = EffectiveIamPolicy::class;
  protected $policyResultsDataType = 'array';

  
  public function setPolicyResults($policyResults)
  {
    $this->policyResults = $policyResults;
  }
  
  public function getPolicyResults()
  {
    return $this->policyResults;
  }
}


class_alias(BatchGetEffectiveIamPoliciesResponse::class, 'Google_Service_CloudAsset_BatchGetEffectiveIamPoliciesResponse');
