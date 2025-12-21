<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\ListSourcesResponse;


class ProjectsSources extends \Google\Service\Resource
{
  
  public function listProjectsSources($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSourcesResponse::class);
  }
}


class_alias(ProjectsSources::class, 'Google_Service_SecurityCommandCenter_Resource_ProjectsSources');
