<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListImpressionMetricsResponse;


class BuyersFilterSetsImpressionMetrics extends \Google\Service\Resource
{
  
  public function listBuyersFilterSetsImpressionMetrics($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListImpressionMetricsResponse::class);
  }
}


class_alias(BuyersFilterSetsImpressionMetrics::class, 'Google_Service_AdExchangeBuyerII_Resource_BuyersFilterSetsImpressionMetrics');
