<?php


namespace Google\Service\OracleDatabase\Resource;

use Google\Service\OracleDatabase\ListEntitlementsResponse;


class ProjectsLocationsEntitlements extends \Google\Service\Resource
{
  
  public function listProjectsLocationsEntitlements($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListEntitlementsResponse::class);
  }
}


class_alias(ProjectsLocationsEntitlements::class, 'Google_Service_OracleDatabase_Resource_ProjectsLocationsEntitlements');
