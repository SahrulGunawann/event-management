<?php


namespace Google\Service\CloudBuild\Resource;

use Google\Service\CloudBuild\BitbucketServerConfig;
use Google\Service\CloudBuild\CloudbuildEmpty;
use Google\Service\CloudBuild\ListBitbucketServerConfigsResponse;
use Google\Service\CloudBuild\Operation;
use Google\Service\CloudBuild\RemoveBitbucketServerConnectedRepositoryRequest;


class ProjectsLocationsBitbucketServerConfigs extends \Google\Service\Resource
{
  
  public function create($parent, BitbucketServerConfig $postBody, $optParams = [])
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
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BitbucketServerConfig::class);
  }
  
  public function listProjectsLocationsBitbucketServerConfigs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBitbucketServerConfigsResponse::class);
  }
  
  public function patch($name, BitbucketServerConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function removeBitbucketServerConnectedRepository($config, RemoveBitbucketServerConnectedRepositoryRequest $postBody, $optParams = [])
  {
    $params = ['config' => $config, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeBitbucketServerConnectedRepository', [$params], CloudbuildEmpty::class);
  }
}


class_alias(ProjectsLocationsBitbucketServerConfigs::class, 'Google_Service_CloudBuild_Resource_ProjectsLocationsBitbucketServerConfigs');
