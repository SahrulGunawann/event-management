<?php


namespace Google\Service\GoogleAnalyticsAdmin\Resource;

use Google\Service\GoogleAnalyticsAdmin\GoogleAnalyticsAdminV1betaReorderEventEditRulesRequest;
use Google\Service\GoogleAnalyticsAdmin\GoogleProtobufEmpty;


class PropertiesDataStreamsEventEditRules extends \Google\Service\Resource
{
  
  public function reorder($parent, GoogleAnalyticsAdminV1betaReorderEventEditRulesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reorder', [$params], GoogleProtobufEmpty::class);
  }
}


class_alias(PropertiesDataStreamsEventEditRules::class, 'Google_Service_GoogleAnalyticsAdmin_Resource_PropertiesDataStreamsEventEditRules');
