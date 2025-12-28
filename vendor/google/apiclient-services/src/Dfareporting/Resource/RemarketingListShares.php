<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\RemarketingListShare;


class RemarketingListShares extends \Google\Service\Resource
{
  
  public function get($profileId, $remarketingListId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'remarketingListId' => $remarketingListId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RemarketingListShare::class);
  }
  
  public function patch($profileId, $id, RemarketingListShare $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], RemarketingListShare::class);
  }
  
  public function update($profileId, RemarketingListShare $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], RemarketingListShare::class);
  }
}


class_alias(RemarketingListShares::class, 'Google_Service_Dfareporting_Resource_RemarketingListShares');
