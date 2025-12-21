<?php


namespace Google\Service\BigLakeService\Resource;

use Google\Service\BigLakeService\Policy;
use Google\Service\BigLakeService\SetIamPolicyRequest;


class ProjectsCatalogsNamespaces extends \Google\Service\Resource
{
  
  public function getIamPolicy($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function setIamPolicy($resource, SetIamPolicyRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
}


class_alias(ProjectsCatalogsNamespaces::class, 'Google_Service_BigLakeService_Resource_ProjectsCatalogsNamespaces');
