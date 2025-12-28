<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\EventTag;
use Google\Service\Dfareporting\EventTagsListResponse;


class EventTags extends \Google\Service\Resource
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
    return $this->call('get', [$params], EventTag::class);
  }
  
  public function insert($profileId, EventTag $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], EventTag::class);
  }
  
  public function listEventTags($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], EventTagsListResponse::class);
  }
  
  public function patch($profileId, $id, EventTag $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], EventTag::class);
  }
  
  public function update($profileId, EventTag $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], EventTag::class);
  }
}


class_alias(EventTags::class, 'Google_Service_Dfareporting_Resource_EventTags');
