<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\ListTargetingOptionsResponse;
use Google\Service\DisplayVideo\SearchTargetingOptionsRequest;
use Google\Service\DisplayVideo\SearchTargetingOptionsResponse;
use Google\Service\DisplayVideo\TargetingOption;


class TargetingTypesTargetingOptions extends \Google\Service\Resource
{
  
  public function get($targetingType, $targetingOptionId, $optParams = [])
  {
    $params = ['targetingType' => $targetingType, 'targetingOptionId' => $targetingOptionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TargetingOption::class);
  }
  
  public function listTargetingTypesTargetingOptions($targetingType, $optParams = [])
  {
    $params = ['targetingType' => $targetingType];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTargetingOptionsResponse::class);
  }
  
  public function search($targetingType, SearchTargetingOptionsRequest $postBody, $optParams = [])
  {
    $params = ['targetingType' => $targetingType, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchTargetingOptionsResponse::class);
  }
}


class_alias(TargetingTypesTargetingOptions::class, 'Google_Service_DisplayVideo_Resource_TargetingTypesTargetingOptions');
