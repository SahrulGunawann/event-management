<?php


namespace Google\Service\Compute;

class SecurityPoliciesListPreconfiguredExpressionSetsResponse extends \Google\Model
{
  protected $preconfiguredExpressionSetsType = SecurityPoliciesWafConfig::class;
  protected $preconfiguredExpressionSetsDataType = '';

  
  public function setPreconfiguredExpressionSets(SecurityPoliciesWafConfig $preconfiguredExpressionSets)
  {
    $this->preconfiguredExpressionSets = $preconfiguredExpressionSets;
  }
  
  public function getPreconfiguredExpressionSets()
  {
    return $this->preconfiguredExpressionSets;
  }
}


class_alias(SecurityPoliciesListPreconfiguredExpressionSetsResponse::class, 'Google_Service_Compute_SecurityPoliciesListPreconfiguredExpressionSetsResponse');
