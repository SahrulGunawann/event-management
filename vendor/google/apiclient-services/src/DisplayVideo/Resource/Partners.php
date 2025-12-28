<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\BulkEditPartnerAssignedTargetingOptionsRequest;
use Google\Service\DisplayVideo\BulkEditPartnerAssignedTargetingOptionsResponse;
use Google\Service\DisplayVideo\ListPartnersResponse;
use Google\Service\DisplayVideo\Partner;


class Partners extends \Google\Service\Resource
{
  
  public function editAssignedTargetingOptions($partnerId, BulkEditPartnerAssignedTargetingOptionsRequest $postBody, $optParams = [])
  {
    $params = ['partnerId' => $partnerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('editAssignedTargetingOptions', [$params], BulkEditPartnerAssignedTargetingOptionsResponse::class);
  }
  
  public function get($partnerId, $optParams = [])
  {
    $params = ['partnerId' => $partnerId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Partner::class);
  }
  
  public function listPartners($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPartnersResponse::class);
  }
}


class_alias(Partners::class, 'Google_Service_DisplayVideo_Resource_Partners');
