<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\ApihubEmpty;
use Google\Service\APIhub\GoogleCloudApihubV1ExternalApi;
use Google\Service\APIhub\GoogleCloudApihubV1ListExternalApisResponse;


class ProjectsLocationsExternalApis extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApihubV1ExternalApi $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApihubV1ExternalApi::class);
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
    return $this->call('get', [$params], GoogleCloudApihubV1ExternalApi::class);
  }
  
  public function listProjectsLocationsExternalApis($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListExternalApisResponse::class);
  }
  
  public function patch($name, GoogleCloudApihubV1ExternalApi $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudApihubV1ExternalApi::class);
  }
}


class_alias(ProjectsLocationsExternalApis::class, 'Google_Service_APIhub_Resource_ProjectsLocationsExternalApis');
