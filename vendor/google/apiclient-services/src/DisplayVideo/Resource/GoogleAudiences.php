<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\GoogleAudience;
use Google\Service\DisplayVideo\ListGoogleAudiencesResponse;


class GoogleAudiences extends \Google\Service\Resource
{
  
  public function get($googleAudienceId, $optParams = [])
  {
    $params = ['googleAudienceId' => $googleAudienceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleAudience::class);
  }
  
  public function listGoogleAudiences($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGoogleAudiencesResponse::class);
  }
}


class_alias(GoogleAudiences::class, 'Google_Service_DisplayVideo_Resource_GoogleAudiences');
