<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\CreativeAssetMetadata;


class CreativeAssets extends \Google\Service\Resource
{
  
  public function insert($profileId, $advertiserId, CreativeAssetMetadata $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'advertiserId' => $advertiserId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CreativeAssetMetadata::class);
  }
}


class_alias(CreativeAssets::class, 'Google_Service_Dfareporting_Resource_CreativeAssets');
