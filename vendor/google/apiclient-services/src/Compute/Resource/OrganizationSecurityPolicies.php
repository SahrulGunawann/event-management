<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\OrganizationSecurityPoliciesListAssociationsResponse;
use Google\Service\Compute\SecurityPoliciesListPreconfiguredExpressionSetsResponse;
use Google\Service\Compute\SecurityPolicy;
use Google\Service\Compute\SecurityPolicyAssociation;
use Google\Service\Compute\SecurityPolicyList;
use Google\Service\Compute\SecurityPolicyRule;


class OrganizationSecurityPolicies extends \Google\Service\Resource
{
  
  public function addAssociation($securityPolicy, SecurityPolicyAssociation $postBody, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addAssociation', [$params], Operation::class);
  }
  
  public function addRule($securityPolicy, SecurityPolicyRule $postBody, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addRule', [$params], Operation::class);
  }
  
  public function copyRules($securityPolicy, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('copyRules', [$params], Operation::class);
  }
  
  public function delete($securityPolicy, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($securityPolicy, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SecurityPolicy::class);
  }
  
  public function getAssociation($securityPolicy, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('getAssociation', [$params], SecurityPolicyAssociation::class);
  }
  
  public function getRule($securityPolicy, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('getRule', [$params], SecurityPolicyRule::class);
  }
  
  public function insert(SecurityPolicy $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listOrganizationSecurityPolicies($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SecurityPolicyList::class);
  }
  
  public function listAssociations($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listAssociations', [$params], OrganizationSecurityPoliciesListAssociationsResponse::class);
  }
  
  public function listPreconfiguredExpressionSets($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listPreconfiguredExpressionSets', [$params], SecurityPoliciesListPreconfiguredExpressionSetsResponse::class);
  }
  
  public function move($securityPolicy, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('move', [$params], Operation::class);
  }
  
  public function patch($securityPolicy, SecurityPolicy $postBody, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function patchRule($securityPolicy, SecurityPolicyRule $postBody, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patchRule', [$params], Operation::class);
  }
  
  public function removeAssociation($securityPolicy, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('removeAssociation', [$params], Operation::class);
  }
  
  public function removeRule($securityPolicy, $optParams = [])
  {
    $params = ['securityPolicy' => $securityPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('removeRule', [$params], Operation::class);
  }
}


class_alias(OrganizationSecurityPolicies::class, 'Google_Service_Compute_Resource_OrganizationSecurityPolicies');
