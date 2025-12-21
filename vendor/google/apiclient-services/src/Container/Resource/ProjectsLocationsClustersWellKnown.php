<?php


namespace Google\Service\Container\Resource;

use Google\Service\Container\GetOpenIDConfigResponse;


class ProjectsLocationsClustersWellKnown extends \Google\Service\Resource
{
  
  public function getOpenidConfiguration($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('getOpenid-configuration', [$params], GetOpenIDConfigResponse::class);
  }
}


class_alias(ProjectsLocationsClustersWellKnown::class, 'Google_Service_Container_Resource_ProjectsLocationsClustersWellKnown');
