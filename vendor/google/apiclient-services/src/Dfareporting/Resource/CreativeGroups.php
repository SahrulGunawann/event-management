<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\CreativeGroup;
use Google\Service\Dfareporting\CreativeGroupsListResponse;


class CreativeGroups extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CreativeGroup::class);
  }
  
  public function insert($profileId, CreativeGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CreativeGroup::class);
  }
  
  public function listCreativeGroups($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CreativeGroupsListResponse::class);
  }
  
  public function patch($profileId, $id, CreativeGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CreativeGroup::class);
  }
  
  public function update($profileId, CreativeGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], CreativeGroup::class);
  }
}


class_alias(CreativeGroups::class, 'Google_Service_Dfareporting_Resource_CreativeGroups');
