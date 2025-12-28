<?php


namespace Google\Service\CustomSearchAPI\Resource;

use Google\Service\CustomSearchAPI\Search;


class Cse extends \Google\Service\Resource
{
  
  public function listCse($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Search::class);
  }
}


class_alias(Cse::class, 'Google_Service_CustomSearchAPI_Resource_Cse');
