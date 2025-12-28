<?php


namespace Google\Service\OSConfig\Resource;

use Google\Service\OSConfig\ListPatchDeploymentsResponse;
use Google\Service\OSConfig\OsconfigEmpty;
use Google\Service\OSConfig\PatchDeployment;
use Google\Service\OSConfig\PausePatchDeploymentRequest;
use Google\Service\OSConfig\ResumePatchDeploymentRequest;


class ProjectsPatchDeployments extends \Google\Service\Resource
{
  
  public function create($parent, PatchDeployment $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], PatchDeployment::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], OsconfigEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PatchDeployment::class);
  }
  
  public function listProjectsPatchDeployments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPatchDeploymentsResponse::class);
  }
  
  public function patch($name, PatchDeployment $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], PatchDeployment::class);
  }
  
  public function pause($name, PausePatchDeploymentRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('pause', [$params], PatchDeployment::class);
  }
  
  public function resume($name, ResumePatchDeploymentRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resume', [$params], PatchDeployment::class);
  }
}


class_alias(ProjectsPatchDeployments::class, 'Google_Service_OSConfig_Resource_ProjectsPatchDeployments');
