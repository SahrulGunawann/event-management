<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\GenerateRecommendationsResponse;
use Google\Service\ShoppingContent\ReportInteractionRequest;


class Recommendations extends \Google\Service\Resource
{
  
  public function generate($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], GenerateRecommendationsResponse::class);
  }
  
  public function reportInteraction($merchantId, ReportInteractionRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reportInteraction', [$params]);
  }
}


class_alias(Recommendations::class, 'Google_Service_ShoppingContent_Resource_Recommendations');
