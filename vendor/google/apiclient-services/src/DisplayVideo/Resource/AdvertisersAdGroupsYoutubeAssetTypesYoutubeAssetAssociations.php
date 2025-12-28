<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\DisplayvideoEmpty;
use Google\Service\DisplayVideo\ListYoutubeAssetAssociationsResponse;
use Google\Service\DisplayVideo\YoutubeAssetAssociation;


class AdvertisersAdGroupsYoutubeAssetTypesYoutubeAssetAssociations extends \Google\Service\Resource
{
  
  public function create($advertiserId, $adGroupId, $youtubeAssetType, YoutubeAssetAssociation $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'adGroupId' => $adGroupId, 'youtubeAssetType' => $youtubeAssetType, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], YoutubeAssetAssociation::class);
  }
  
  public function delete($advertiserId, $adGroupId, $youtubeAssetType, $youtubeAssetAssociationId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'adGroupId' => $adGroupId, 'youtubeAssetType' => $youtubeAssetType, 'youtubeAssetAssociationId' => $youtubeAssetAssociationId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], DisplayvideoEmpty::class);
  }
  
  public function listAdvertisersAdGroupsYoutubeAssetTypesYoutubeAssetAssociations($advertiserId, $adGroupId, $youtubeAssetType, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'adGroupId' => $adGroupId, 'youtubeAssetType' => $youtubeAssetType];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListYoutubeAssetAssociationsResponse::class);
  }
}


class_alias(AdvertisersAdGroupsYoutubeAssetTypesYoutubeAssetAssociations::class, 'Google_Service_DisplayVideo_Resource_AdvertisersAdGroupsYoutubeAssetTypesYoutubeAssetAssociations');
