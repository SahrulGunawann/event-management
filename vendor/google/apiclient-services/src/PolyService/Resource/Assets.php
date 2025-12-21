<?php


namespace Google\Service\PolyService\Resource;

use Google\Service\PolyService\Asset;
use Google\Service\PolyService\ListAssetsResponse;


class Assets extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Asset::class);
  }
  
  public function listAssets($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAssetsResponse::class);
  }
}


class_alias(Assets::class, 'Google_Service_PolyService_Resource_Assets');
