<?php


namespace Google\Service\AreaInsights\Resource;

use Google\Service\AreaInsights\ComputeInsightsRequest;
use Google\Service\AreaInsights\ComputeInsightsResponse;


class V1 extends \Google\Service\Resource
{
  
  public function computeInsights(ComputeInsightsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('computeInsights', [$params], ComputeInsightsResponse::class);
  }
}


class_alias(V1::class, 'Google_Service_AreaInsights_Resource_V1');
