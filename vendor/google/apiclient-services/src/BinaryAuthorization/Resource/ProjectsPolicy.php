<?php


namespace Google\Service\BinaryAuthorization\Resource;

use Google\Service\BinaryAuthorization\IamPolicy;
use Google\Service\BinaryAuthorization\SetIamPolicyRequest;
use Google\Service\BinaryAuthorization\TestIamPermissionsRequest;
use Google\Service\BinaryAuthorization\TestIamPermissionsResponse;


class ProjectsPolicy extends \Google\Service\Resource
{
  
  public function getIamPolicy($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], IamPolicy::class);
  }
  
  public function setIamPolicy($resource, SetIamPolicyRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], IamPolicy::class);
  }
  
  public function testIamPermissions($resource, TestIamPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestIamPermissionsResponse::class);
  }
}


class_alias(ProjectsPolicy::class, 'Google_Service_BinaryAuthorization_Resource_ProjectsPolicy');
