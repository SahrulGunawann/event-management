<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\AssignedTargetingOption;
use Google\Service\DisplayVideo\ListYoutubeAdGroupAssignedTargetingOptionsResponse;


class AdvertisersYoutubeAdGroupsTargetingTypesAssignedTargetingOptions extends \Google\Service\Resource
{
  
  public function get($advertiserId, $youtubeAdGroupId, $targetingType, $assignedTargetingOptionId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'youtubeAdGroupId' => $youtubeAdGroupId, 'targetingType' => $targetingType, 'assignedTargetingOptionId' => $assignedTargetingOptionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AssignedTargetingOption::class);
  }
  
  public function listAdvertisersYoutubeAdGroupsTargetingTypesAssignedTargetingOptions($advertiserId, $youtubeAdGroupId, $targetingType, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'youtubeAdGroupId' => $youtubeAdGroupId, 'targetingType' => $targetingType];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListYoutubeAdGroupAssignedTargetingOptionsResponse::class);
  }
}


class_alias(AdvertisersYoutubeAdGroupsTargetingTypesAssignedTargetingOptions::class, 'Google_Service_DisplayVideo_Resource_AdvertisersYoutubeAdGroupsTargetingTypesAssignedTargetingOptions');
