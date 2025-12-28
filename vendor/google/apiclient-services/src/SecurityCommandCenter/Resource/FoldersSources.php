<?php


namespace Google\Service\SecurityCommandCenter\Resource;

use Google\Service\SecurityCommandCenter\ListSourcesResponse;


class FoldersSources extends \Google\Service\Resource
{
  
  public function listFoldersSources($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSourcesResponse::class);
  }
}


class_alias(FoldersSources::class, 'Google_Service_SecurityCommandCenter_Resource_FoldersSources');
