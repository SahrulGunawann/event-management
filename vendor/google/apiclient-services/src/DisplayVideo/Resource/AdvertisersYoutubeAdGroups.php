<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\BulkListAdGroupAssignedTargetingOptionsResponse;
use Google\Service\DisplayVideo\ListYoutubeAdGroupsResponse;
use Google\Service\DisplayVideo\YoutubeAdGroup;


class AdvertisersYoutubeAdGroups extends \Google\Service\Resource
{
  
  public function bulkListAdGroupAssignedTargetingOptions($advertiserId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('bulkListAdGroupAssignedTargetingOptions', [$params], BulkListAdGroupAssignedTargetingOptionsResponse::class);
  }
  
  public function get($advertiserId, $youtubeAdGroupId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'youtubeAdGroupId' => $youtubeAdGroupId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], YoutubeAdGroup::class);
  }
  
  public function listAdvertisersYoutubeAdGroups($advertiserId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListYoutubeAdGroupsResponse::class);
  }
}


class_alias(AdvertisersYoutubeAdGroups::class, 'Google_Service_DisplayVideo_Resource_AdvertisersYoutubeAdGroups');
