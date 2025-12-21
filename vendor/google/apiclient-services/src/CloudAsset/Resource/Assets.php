<?php


namespace Google\Service\CloudAsset\Resource;

use Google\Service\CloudAsset\ListAssetsResponse;


class Assets extends \Google\Service\Resource
{
  
  public function listAssets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAssetsResponse::class);
  }
}


class_alias(Assets::class, 'Google_Service_CloudAsset_Resource_Assets');
