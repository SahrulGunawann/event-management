<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\BillingProfile;
use Google\Service\Dfareporting\BillingProfilesListResponse;


class BillingProfiles extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BillingProfile::class);
  }
  
  public function listBillingProfiles($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], BillingProfilesListResponse::class);
  }
  
  public function update($profileId, BillingProfile $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], BillingProfile::class);
  }
}


class_alias(BillingProfiles::class, 'Google_Service_Dfareporting_Resource_BillingProfiles');
