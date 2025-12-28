<?php


namespace Google\Service\SecurityPosture\Resource;

use Google\Service\SecurityPosture\ListPostureTemplatesResponse;
use Google\Service\SecurityPosture\PostureTemplate;


class OrganizationsLocationsPostureTemplates extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PostureTemplate::class);
  }
  
  public function listOrganizationsLocationsPostureTemplates($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPostureTemplatesResponse::class);
  }
}


class_alias(OrganizationsLocationsPostureTemplates::class, 'Google_Service_SecurityPosture_Resource_OrganizationsLocationsPostureTemplates');
