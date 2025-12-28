<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\ApihubEmpty;
use Google\Service\APIhub\GoogleCloudApihubV1Curation;
use Google\Service\APIhub\GoogleCloudApihubV1ListCurationsResponse;


class ProjectsLocationsCurations extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApihubV1Curation $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApihubV1Curation::class);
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
    return $this->call('get', [$params], GoogleCloudApihubV1Curation::class);
  }
  
  public function listProjectsLocationsCurations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListCurationsResponse::class);
  }
  
  public function patch($name, GoogleCloudApihubV1Curation $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudApihubV1Curation::class);
  }
}


class_alias(ProjectsLocationsCurations::class, 'Google_Service_APIhub_Resource_ProjectsLocationsCurations');
