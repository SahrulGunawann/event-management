<?php


namespace Google\Service\CustomSearchAPI\Resource;

use Google\Service\CustomSearchAPI\Search;


class CseSiterestrict extends \Google\Service\Resource
{
  
  public function listCseSiterestrict($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Search::class);
  }
}


class_alias(CseSiterestrict::class, 'Google_Service_CustomSearchAPI_Resource_CseSiterestrict');
