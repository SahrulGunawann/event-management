<?php


namespace Google\Service\Safebrowsing\Resource;

use Google\Service\Safebrowsing\GoogleSecuritySafebrowsingV5HashList;


class HashList extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleSecuritySafebrowsingV5HashList::class);
  }
}


class_alias(HashList::class, 'Google_Service_Safebrowsing_Resource_HashList');
