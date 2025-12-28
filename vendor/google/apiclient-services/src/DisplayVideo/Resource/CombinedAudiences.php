<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\CombinedAudience;
use Google\Service\DisplayVideo\ListCombinedAudiencesResponse;


class CombinedAudiences extends \Google\Service\Resource
{
  
  public function get($combinedAudienceId, $optParams = [])
  {
    $params = ['combinedAudienceId' => $combinedAudienceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CombinedAudience::class);
  }
  
  public function listCombinedAudiences($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCombinedAudiencesResponse::class);
  }
}


class_alias(CombinedAudiences::class, 'Google_Service_DisplayVideo_Resource_CombinedAudiences');
