<?php


namespace Google\Service\Kgsearch\Resource;

use Google\Service\Kgsearch\SearchResponse;


class Entities extends \Google\Service\Resource
{
  
  public function search($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchResponse::class);
  }
}


class_alias(Entities::class, 'Google_Service_Kgsearch_Resource_Entities');
