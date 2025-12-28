<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\ListQuerySourcesResponse;


class QuerySources extends \Google\Service\Resource
{
  
  public function listQuerySources($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListQuerySourcesResponse::class);
  }
}


class_alias(QuerySources::class, 'Google_Service_CloudSearch_Resource_QuerySources');
