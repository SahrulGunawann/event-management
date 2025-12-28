<?php


namespace Google\Service\Vision\Resource;

use Google\Service\Vision\ListProductsInProductSetResponse;


class ProjectsLocationsProductSetsProducts extends \Google\Service\Resource
{
  
  public function listProjectsLocationsProductSetsProducts($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListProductsInProductSetResponse::class);
  }
}


class_alias(ProjectsLocationsProductSetsProducts::class, 'Google_Service_Vision_Resource_ProjectsLocationsProductSetsProducts');
