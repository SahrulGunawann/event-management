<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\GoogleCloudApihubV1DisablePluginRequest;
use Google\Service\APIhub\GoogleCloudApihubV1EnablePluginRequest;
use Google\Service\APIhub\GoogleCloudApihubV1ListPluginsResponse;
use Google\Service\APIhub\GoogleCloudApihubV1Plugin;
use Google\Service\APIhub\GoogleCloudApihubV1StyleGuide;
use Google\Service\APIhub\GoogleLongrunningOperation;


class ProjectsLocationsPlugins extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApihubV1Plugin $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApihubV1Plugin::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function disable($name, GoogleCloudApihubV1DisablePluginRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('disable', [$params], GoogleCloudApihubV1Plugin::class);
  }
  
  public function enable($name, GoogleCloudApihubV1EnablePluginRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('enable', [$params], GoogleCloudApihubV1Plugin::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApihubV1Plugin::class);
  }
  
  public function getStyleGuide($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getStyleGuide', [$params], GoogleCloudApihubV1StyleGuide::class);
  }
  
  public function listProjectsLocationsPlugins($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListPluginsResponse::class);
  }
  
  public function updateStyleGuide($name, GoogleCloudApihubV1StyleGuide $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateStyleGuide', [$params], GoogleCloudApihubV1StyleGuide::class);
  }
}


class_alias(ProjectsLocationsPlugins::class, 'Google_Service_APIhub_Resource_ProjectsLocationsPlugins');
