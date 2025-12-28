<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\AdAsset;
use Google\Service\DisplayVideo\BulkCreateAdAssetsRequest;
use Google\Service\DisplayVideo\BulkCreateAdAssetsResponse;
use Google\Service\DisplayVideo\CreateAdAssetRequest;
use Google\Service\DisplayVideo\ListAdAssetsResponse;
use Google\Service\DisplayVideo\UploadAdAssetRequest;
use Google\Service\DisplayVideo\UploadAdAssetResponse;


class AdvertisersAdAssets extends \Google\Service\Resource
{
  
  public function bulkCreate($advertiserId, BulkCreateAdAssetsRequest $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('bulkCreate', [$params], BulkCreateAdAssetsResponse::class);
  }
  
  public function create($advertiserId, CreateAdAssetRequest $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AdAsset::class);
  }
  
  public function get($advertiserId, $adAssetId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'adAssetId' => $adAssetId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AdAsset::class);
  }
  
  public function listAdvertisersAdAssets($advertiserId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAdAssetsResponse::class);
  }
  
  public function upload($advertiserId, UploadAdAssetRequest $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], UploadAdAssetResponse::class);
  }
}


class_alias(AdvertisersAdAssets::class, 'Google_Service_DisplayVideo_Resource_AdvertisersAdAssets');
