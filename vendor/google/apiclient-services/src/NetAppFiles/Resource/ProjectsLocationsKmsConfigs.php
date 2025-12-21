<?php


namespace Google\Service\NetAppFiles\Resource;

use Google\Service\NetAppFiles\EncryptVolumesRequest;
use Google\Service\NetAppFiles\KmsConfig;
use Google\Service\NetAppFiles\ListKmsConfigsResponse;
use Google\Service\NetAppFiles\Operation;
use Google\Service\NetAppFiles\VerifyKmsConfigRequest;
use Google\Service\NetAppFiles\VerifyKmsConfigResponse;


class ProjectsLocationsKmsConfigs extends \Google\Service\Resource
{
  
  public function create($parent, KmsConfig $postBody, $optParams = [])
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
  
  public function encrypt($name, EncryptVolumesRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('encrypt', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], KmsConfig::class);
  }
  
  public function listProjectsLocationsKmsConfigs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListKmsConfigsResponse::class);
  }
  
  public function patch($name, KmsConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function verify($name, VerifyKmsConfigRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('verify', [$params], VerifyKmsConfigResponse::class);
  }
}


class_alias(ProjectsLocationsKmsConfigs::class, 'Google_Service_NetAppFiles_Resource_ProjectsLocationsKmsConfigs');
