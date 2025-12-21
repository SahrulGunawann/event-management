<?php


namespace Google\Service\ChecksService\Resource;

use Google\Service\ChecksService\ChecksEmpty;
use Google\Service\ChecksService\FindPrivacyPolicyRequest;
use Google\Service\ChecksService\ListPrivacyPoliciesResponse;
use Google\Service\ChecksService\Operation;
use Google\Service\ChecksService\PrivacyPolicy;


class ProjectsPrivacyPolicies extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ChecksEmpty::class);
  }
  
  public function find($parent, FindPrivacyPolicyRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('find', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PrivacyPolicy::class);
  }
  
  public function listProjectsPrivacyPolicies($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPrivacyPoliciesResponse::class);
  }
}


class_alias(ProjectsPrivacyPolicies::class, 'Google_Service_ChecksService_Resource_ProjectsPrivacyPolicies');
