<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\ApihubEmpty;
use Google\Service\APIhub\GoogleCloudApihubV1Attribute;
use Google\Service\APIhub\GoogleCloudApihubV1ListAttributesResponse;


class ProjectsLocationsAttributes extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApihubV1Attribute $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApihubV1Attribute::class);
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
    return $this->call('get', [$params], GoogleCloudApihubV1Attribute::class);
  }
  
  public function listProjectsLocationsAttributes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListAttributesResponse::class);
  }
  
  public function patch($name, GoogleCloudApihubV1Attribute $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudApihubV1Attribute::class);
  }
}


class_alias(ProjectsLocationsAttributes::class, 'Google_Service_APIhub_Resource_ProjectsLocationsAttributes');
