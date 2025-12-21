<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListBidMetricsResponse;


class BuyersFilterSetsBidMetrics extends \Google\Service\Resource
{
  
  public function listBuyersFilterSetsBidMetrics($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBidMetricsResponse::class);
  }
}


class_alias(BuyersFilterSetsBidMetrics::class, 'Google_Service_AdExchangeBuyerII_Resource_BuyersFilterSetsBidMetrics');
