<?php


namespace Google\Service\Config\Resource;

use Google\Service\Config\ConfigEmpty;
use Google\Service\Config\DeleteStatefileRequest;
use Google\Service\Config\Deployment;
use Google\Service\Config\ExportDeploymentStatefileRequest;
use Google\Service\Config\ImportStatefileRequest;
use Google\Service\Config\ListDeploymentsResponse;
use Google\Service\Config\LockDeploymentRequest;
use Google\Service\Config\LockInfo;
use Google\Service\Config\Operation;
use Google\Service\Config\Policy;
use Google\Service\Config\SetIamPolicyRequest;
use Google\Service\Config\Statefile;
use Google\Service\Config\TestIamPermissionsRequest;
use Google\Service\Config\TestIamPermissionsResponse;
use Google\Service\Config\UnlockDeploymentRequest;


class ProjectsLocationsDeployments extends \Google\Service\Resource
{
  
  public function create($parent, Deployment $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function deleteState($name, DeleteStatefileRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('deleteState', [$params], ConfigEmpty::class);
  }
  
  public function exportLock($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('exportLock', [$params], LockInfo::class);
  }
  
  public function exportState($parent, ExportDeploymentStatefileRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('exportState', [$params], Statefile::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Deployment::class);
  }
  
  public function getIamPolicy($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function importState($parent, ImportStatefileRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('importState', [$params], Statefile::class);
  }
  
  public function listProjectsLocationsDeployments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDeploymentsResponse::class);
  }
  
  public function lock($name, LockDeploymentRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lock', [$params], Operation::class);
  }
  
  public function patch($name, Deployment $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function setIamPolicy($resource, SetIamPolicyRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function testIamPermissions($resource, TestIamPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestIamPermissionsResponse::class);
  }
  
  public function unlock($name, UnlockDeploymentRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('unlock', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsDeployments::class, 'Google_Service_Config_Resource_ProjectsLocationsDeployments');
