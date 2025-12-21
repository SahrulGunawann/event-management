<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\BulkListCampaignAssignedTargetingOptionsResponse;
use Google\Service\DisplayVideo\Campaign;
use Google\Service\DisplayVideo\DisplayvideoEmpty;
use Google\Service\DisplayVideo\ListCampaignsResponse;


class AdvertisersCampaigns extends \Google\Service\Resource
{
  
  public function create($advertiserId, Campaign $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Campaign::class);
  }
  
  public function delete($advertiserId, $campaignId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'campaignId' => $campaignId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], DisplayvideoEmpty::class);
  }
  
  public function get($advertiserId, $campaignId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'campaignId' => $campaignId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Campaign::class);
  }
  
  public function listAdvertisersCampaigns($advertiserId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCampaignsResponse::class);
  }
  
  public function listAssignedTargetingOptions($advertiserId, $campaignId, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'campaignId' => $campaignId];
    $params = array_merge($params, $optParams);
    return $this->call('listAssignedTargetingOptions', [$params], BulkListCampaignAssignedTargetingOptionsResponse::class);
  }
  
  public function patch($advertiserId, $campaignId, Campaign $postBody, $optParams = [])
  {
    $params = ['advertiserId' => $advertiserId, 'campaignId' => $campaignId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Campaign::class);
  }
}


class_alias(AdvertisersCampaigns::class, 'Google_Service_DisplayVideo_Resource_AdvertisersCampaigns');
