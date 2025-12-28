<?php


namespace Google\Service\Script\Resource;

use Google\Service\Script\Deployment;
use Google\Service\Script\DeploymentConfig;
use Google\Service\Script\ListDeploymentsResponse;
use Google\Service\Script\ScriptEmpty;
use Google\Service\Script\UpdateDeploymentRequest;


class ProjectsDeployments extends \Google\Service\Resource
{
  
  public function create($scriptId, DeploymentConfig $postBody, $optParams = [])
  {
    $params = ['scriptId' => $scriptId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Deployment::class);
  }
  
  public function delete($scriptId, $deploymentId, $optParams = [])
  {
    $params = ['scriptId' => $scriptId, 'deploymentId' => $deploymentId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ScriptEmpty::class);
  }
  
  public function get($scriptId, $deploymentId, $optParams = [])
  {
    $params = ['scriptId' => $scriptId, 'deploymentId' => $deploymentId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Deployment::class);
  }
  
  public function listProjectsDeployments($scriptId, $optParams = [])
  {
    $params = ['scriptId' => $scriptId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDeploymentsResponse::class);
  }
  
  public function update($scriptId, $deploymentId, UpdateDeploymentRequest $postBody, $optParams = [])
  {
    $params = ['scriptId' => $scriptId, 'deploymentId' => $deploymentId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Deployment::class);
  }
}


class_alias(ProjectsDeployments::class, 'Google_Service_Script_Resource_ProjectsDeployments');
