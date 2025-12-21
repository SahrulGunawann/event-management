<?php


namespace Google\Service\DataprocMetastore\Resource;

use Google\Service\DataprocMetastore\Policy;
use Google\Service\DataprocMetastore\SetIamPolicyRequest;


class ProjectsLocationsServicesDatabasesTables extends \Google\Service\Resource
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


class_alias(ProjectsLocationsServicesDatabasesTables::class, 'Google_Service_DataprocMetastore_Resource_ProjectsLocationsServicesDatabasesTables');
