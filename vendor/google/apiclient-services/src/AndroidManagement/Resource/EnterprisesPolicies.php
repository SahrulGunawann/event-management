<?php


namespace Google\Service\AndroidManagement\Resource;

use Google\Service\AndroidManagement\AndroidmanagementEmpty;
use Google\Service\AndroidManagement\ListPoliciesResponse;
use Google\Service\AndroidManagement\ModifyPolicyApplicationsRequest;
use Google\Service\AndroidManagement\ModifyPolicyApplicationsResponse;
use Google\Service\AndroidManagement\Policy;
use Google\Service\AndroidManagement\RemovePolicyApplicationsRequest;
use Google\Service\AndroidManagement\RemovePolicyApplicationsResponse;


class EnterprisesPolicies extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], AndroidmanagementEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Policy::class);
  }
  
  public function listEnterprisesPolicies($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPoliciesResponse::class);
  }
  
  public function modifyPolicyApplications($name, ModifyPolicyApplicationsRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('modifyPolicyApplications', [$params], ModifyPolicyApplicationsResponse::class);
  }
  
  public function patch($name, Policy $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Policy::class);
  }
  
  public function removePolicyApplications($name, RemovePolicyApplicationsRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removePolicyApplications', [$params], RemovePolicyApplicationsResponse::class);
  }
}


class_alias(EnterprisesPolicies::class, 'Google_Service_AndroidManagement_Resource_EnterprisesPolicies');
