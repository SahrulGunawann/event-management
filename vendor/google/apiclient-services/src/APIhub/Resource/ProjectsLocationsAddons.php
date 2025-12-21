<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\GoogleCloudApihubV1Addon;
use Google\Service\APIhub\GoogleCloudApihubV1ListAddonsResponse;
use Google\Service\APIhub\GoogleCloudApihubV1ManageAddonConfigRequest;
use Google\Service\APIhub\GoogleLongrunningOperation;


class ProjectsLocationsAddons extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApihubV1Addon::class);
  }
  
  public function listProjectsLocationsAddons($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListAddonsResponse::class);
  }
  
  public function manageConfig($name, GoogleCloudApihubV1ManageAddonConfigRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('manageConfig', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsAddons::class, 'Google_Service_APIhub_Resource_ProjectsLocationsAddons');
