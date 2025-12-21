<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\ApihubEmpty;
use Google\Service\APIhub\GoogleCloudApihubV1ApiOperation;
use Google\Service\APIhub\GoogleCloudApihubV1ListApiOperationsResponse;


class ProjectsLocationsApisVersionsOperations extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApihubV1ApiOperation $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApihubV1ApiOperation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ApihubEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApihubV1ApiOperation::class);
  }
  
  public function listProjectsLocationsApisVersionsOperations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListApiOperationsResponse::class);
  }
  
  public function patch($name, GoogleCloudApihubV1ApiOperation $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudApihubV1ApiOperation::class);
  }
}


class_alias(ProjectsLocationsApisVersionsOperations::class, 'Google_Service_APIhub_Resource_ProjectsLocationsApisVersionsOperations');
