<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\ApihubEmpty;
use Google\Service\APIhub\GoogleCloudApihubV1FetchAdditionalSpecContentResponse;
use Google\Service\APIhub\GoogleCloudApihubV1LintSpecRequest;
use Google\Service\APIhub\GoogleCloudApihubV1ListSpecsResponse;
use Google\Service\APIhub\GoogleCloudApihubV1Spec;
use Google\Service\APIhub\GoogleCloudApihubV1SpecContents;


class ProjectsLocationsApisVersionsSpecs extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApihubV1Spec $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApihubV1Spec::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ApihubEmpty::class);
  }
  
  public function fetchAdditionalSpecContent($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('fetchAdditionalSpecContent', [$params], GoogleCloudApihubV1FetchAdditionalSpecContentResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApihubV1Spec::class);
  }
  
  public function getContents($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getContents', [$params], GoogleCloudApihubV1SpecContents::class);
  }
  
  public function lint($name, GoogleCloudApihubV1LintSpecRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lint', [$params], ApihubEmpty::class);
  }
  
  public function listProjectsLocationsApisVersionsSpecs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListSpecsResponse::class);
  }
  
  public function patch($name, GoogleCloudApihubV1Spec $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudApihubV1Spec::class);
  }
}


class_alias(ProjectsLocationsApisVersionsSpecs::class, 'Google_Service_APIhub_Resource_ProjectsLocationsApisVersionsSpecs');
