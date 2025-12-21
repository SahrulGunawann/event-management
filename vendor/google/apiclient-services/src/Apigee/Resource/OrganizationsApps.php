<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1App;
use Google\Service\Apigee\GoogleCloudApigeeV1ListAppsResponse;


class OrganizationsApps extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApigeeV1App::class);
  }
  
  public function listOrganizationsApps($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListAppsResponse::class);
  }
}


class_alias(OrganizationsApps::class, 'Google_Service_Apigee_Resource_OrganizationsApps');
