<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\TargetableRemarketingList;
use Google\Service\Dfareporting\TargetableRemarketingListsListResponse;


class TargetableRemarketingLists extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetableRemarketingList::class);
  }
  
  public function listTargetableRemarketingLists($profileId, $advertiserId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'advertiserId' => $advertiserId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TargetableRemarketingListsListResponse::class);
  }
}


class_alias(TargetableRemarketingLists::class, 'Google_Service_Dfareporting_Resource_TargetableRemarketingLists');
