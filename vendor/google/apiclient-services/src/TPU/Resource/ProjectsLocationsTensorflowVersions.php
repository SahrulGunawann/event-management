<?php


namespace Google\Service\TPU\Resource;

use Google\Service\TPU\ListTensorFlowVersionsResponse;
use Google\Service\TPU\TensorFlowVersion;


class ProjectsLocationsTensorflowVersions extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TensorFlowVersion::class);
  }
  
  public function listProjectsLocationsTensorflowVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTensorFlowVersionsResponse::class);
  }
}


class_alias(ProjectsLocationsTensorflowVersions::class, 'Google_Service_TPU_Resource_ProjectsLocationsTensorflowVersions');
