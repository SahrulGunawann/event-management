<?php


namespace Google\Service\Config\Resource;

use Google\Service\Config\ListTerraformVersionsResponse;
use Google\Service\Config\TerraformVersion;


class ProjectsLocationsTerraformVersions extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TerraformVersion::class);
  }
  
  public function listProjectsLocationsTerraformVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTerraformVersionsResponse::class);
  }
}


class_alias(ProjectsLocationsTerraformVersions::class, 'Google_Service_Config_Resource_ProjectsLocationsTerraformVersions');
