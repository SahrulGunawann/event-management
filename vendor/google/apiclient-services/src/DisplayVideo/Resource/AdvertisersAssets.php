<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\CreateAssetRequest;
use Google\Service\DisplayVideo\CreateAssetResponse;


class AdvertisersAssets extends \Google\Service\Resource
{
  
  public function upload($advertiserId, CreateAssetRequest $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], CreateAssetResponse::class);
  }
}


class_alias(AdvertisersAssets::class, 'Google_Service_DisplayVideo_Resource_AdvertisersAssets');
