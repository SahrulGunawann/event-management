<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\Campaign;
use Google\Service\Dfareporting\CampaignsListResponse;


class Campaigns extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Campaign::class);
  }
  
  public function insert($profileId, Campaign $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Campaign::class);
  }
  
  public function listCampaigns($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CampaignsListResponse::class);
  }
  
  public function patch($profileId, $id, Campaign $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Campaign::class);
  }
  
  public function update($profileId, Campaign $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Campaign::class);
  }
}


class_alias(Campaigns::class, 'Google_Service_Dfareporting_Resource_Campaigns');
