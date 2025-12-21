<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\ApihubEmpty;
use Google\Service\APIhub\GoogleCloudApihubV1ListVersionsResponse;
use Google\Service\APIhub\GoogleCloudApihubV1Version;


class ProjectsLocationsApisVersions extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApihubV1Version $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApihubV1Version::class);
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
    return $this->call('get', [$params], GoogleCloudApihubV1Version::class);
  }
  
  public function listProjectsLocationsApisVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListVersionsResponse::class);
  }
  
  public function patch($name, GoogleCloudApihubV1Version $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudApihubV1Version::class);
  }
}


class_alias(ProjectsLocationsApisVersions::class, 'Google_Service_APIhub_Resource_ProjectsLocationsApisVersions');
