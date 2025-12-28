<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\FirewallPoliciesListAssociationsResponse;
use Google\Service\Compute\FirewallPolicy;
use Google\Service\Compute\FirewallPolicyAssociation;
use Google\Service\Compute\FirewallPolicyList;
use Google\Service\Compute\FirewallPolicyRule;
use Google\Service\Compute\GlobalOrganizationSetPolicyRequest;
use Google\Service\Compute\Operation;
use Google\Service\Compute\Policy;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class FirewallPolicies extends \Google\Service\Resource
{
  
  public function addAssociation($firewallPolicy, FirewallPolicyAssociation $postBody, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addAssociation', [$params], Operation::class);
  }
  
  public function addRule($firewallPolicy, FirewallPolicyRule $postBody, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addRule', [$params], Operation::class);
  }
  
  public function cloneRules($firewallPolicy, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('cloneRules', [$params], Operation::class);
  }
  
  public function delete($firewallPolicy, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($firewallPolicy, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FirewallPolicy::class);
  }
  
  public function getAssociation($firewallPolicy, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('getAssociation', [$params], FirewallPolicyAssociation::class);
  }
  
  public function getIamPolicy($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function getRule($firewallPolicy, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('getRule', [$params], FirewallPolicyRule::class);
  }
  
  public function insert(FirewallPolicy $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listFirewallPolicies($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FirewallPolicyList::class);
  }
  
  public function listAssociations($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listAssociations', [$params], FirewallPoliciesListAssociationsResponse::class);
  }
  
  public function move($firewallPolicy, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('move', [$params], Operation::class);
  }
  
  public function patch($firewallPolicy, FirewallPolicy $postBody, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function patchRule($firewallPolicy, FirewallPolicyRule $postBody, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patchRule', [$params], Operation::class);
  }
  
  public function removeAssociation($firewallPolicy, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('removeAssociation', [$params], Operation::class);
  }
  
  public function removeRule($firewallPolicy, $optParams = [])
  {
    $params = ['firewallPolicy' => $firewallPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('removeRule', [$params], Operation::class);
  }
  
  public function setIamPolicy($resource, GlobalOrganizationSetPolicyRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function testIamPermissions($resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(FirewallPolicies::class, 'Google_Service_Compute_Resource_FirewallPolicies');
