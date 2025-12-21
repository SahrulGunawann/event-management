<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\RemarketingList;
use Google\Service\Dfareporting\RemarketingListsListResponse;


class RemarketingLists extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RemarketingList::class);
  }
  
  public function insert($profileId, RemarketingList $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], RemarketingList::class);
  }
  
  public function listRemarketingLists($profileId, $advertiserId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], RemarketingListsListResponse::class);
  }
  
  public function patch($profileId, $id, RemarketingList $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], RemarketingList::class);
  }
  
  public function update($profileId, RemarketingList $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], RemarketingList::class);
  }
}


class_alias(RemarketingLists::class, 'Google_Service_Dfareporting_Resource_RemarketingLists');
