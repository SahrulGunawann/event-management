<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListImpressionMetricsResponse;


class BiddersAccountsFilterSetsImpressionMetrics extends \Google\Service\Resource
{
  
  public function listBiddersAccountsFilterSetsImpressionMetrics($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListImpressionMetricsResponse::class);
  }
}


class_alias(BiddersAccountsFilterSetsImpressionMetrics::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersAccountsFilterSetsImpressionMetrics');
