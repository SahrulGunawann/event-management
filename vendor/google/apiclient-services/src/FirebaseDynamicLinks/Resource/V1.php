<?php


namespace Google\Service\FirebaseDynamicLinks\Resource;

use Google\Service\FirebaseDynamicLinks\DynamicLinkStats;
use Google\Service\FirebaseDynamicLinks\GetIosPostInstallAttributionRequest;
use Google\Service\FirebaseDynamicLinks\GetIosPostInstallAttributionResponse;
use Google\Service\FirebaseDynamicLinks\GetIosReopenAttributionRequest;
use Google\Service\FirebaseDynamicLinks\GetIosReopenAttributionResponse;


class V1 extends \Google\Service\Resource
{
  
  public function getLinkStats($dynamicLink, $optParams = [])
  {
    $params = ['dynamicLink' => $dynamicLink];
    $params = array_merge($params, $optParams);
    return $this->call('getLinkStats', [$params], DynamicLinkStats::class);
  }
  
  public function installAttribution(GetIosPostInstallAttributionRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('installAttribution', [$params], GetIosPostInstallAttributionResponse::class);
  }
  
  public function reopenAttribution(GetIosReopenAttributionRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reopenAttribution', [$params], GetIosReopenAttributionResponse::class);
  }
}


class_alias(V1::class, 'Google_Service_FirebaseDynamicLinks_Resource_V1');
