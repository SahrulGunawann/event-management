<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\AssignedTargetingOption;
use Google\Service\DisplayVideo\DisplayvideoEmpty;
use Google\Service\DisplayVideo\ListPartnerAssignedTargetingOptionsResponse;


class PartnersTargetingTypesAssignedTargetingOptions extends \Google\Service\Resource
{
  
  public function create($partnerId, $targetingType, AssignedTargetingOption $postBody, $optParams = [])
  {
    $params = ['partnerId' => $partnerId, 'targetingType' => $targetingType, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AssignedTargetingOption::class);
  }
  
  public function delete($partnerId, $targetingType, $assignedTargetingOptionId, $optParams = [])
  {
    $params = ['partnerId' => $partnerId, 'targetingType' => $targetingType, 'assignedTargetingOptionId' => $assignedTargetingOptionId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], DisplayvideoEmpty::class);
  }
  
  public function get($partnerId, $targetingType, $assignedTargetingOptionId, $optParams = [])
  {
    $params = ['partnerId' => $partnerId, 'targetingType' => $targetingType, 'assignedTargetingOptionId' => $assignedTargetingOptionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AssignedTargetingOption::class);
  }
  
  public function listPartnersTargetingTypesAssignedTargetingOptions($partnerId, $targetingType, $optParams = [])
  {
    $params = ['partnerId' => $partnerId, 'targetingType' => $targetingType];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPartnerAssignedTargetingOptionsResponse::class);
  }
}


class_alias(PartnersTargetingTypesAssignedTargetingOptions::class, 'Google_Service_DisplayVideo_Resource_PartnersTargetingTypesAssignedTargetingOptions');
