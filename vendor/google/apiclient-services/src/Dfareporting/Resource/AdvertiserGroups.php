<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\AdvertiserGroup;
use Google\Service\Dfareporting\AdvertiserGroupsListResponse;


class AdvertiserGroups extends \Google\Service\Resource
{
  
  public function delete($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AdvertiserGroup::class);
  }
  
  public function insert($profileId, AdvertiserGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], AdvertiserGroup::class);
  }
  
  public function listAdvertiserGroups($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AdvertiserGroupsListResponse::class);
  }
  
  public function patch($profileId, $id, AdvertiserGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AdvertiserGroup::class);
  }
  
  public function update($profileId, AdvertiserGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], AdvertiserGroup::class);
  }
}


class_alias(AdvertiserGroups::class, 'Google_Service_Dfareporting_Resource_AdvertiserGroups');
