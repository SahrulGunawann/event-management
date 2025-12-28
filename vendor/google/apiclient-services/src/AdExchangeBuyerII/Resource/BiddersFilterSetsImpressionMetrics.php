<?php


namespace Google\Service\AdExchangeBuyerII\Resource;

use Google\Service\AdExchangeBuyerII\ListImpressionMetricsResponse;


class BiddersFilterSetsImpressionMetrics extends \Google\Service\Resource
{
  
  public function listBiddersFilterSetsImpressionMetrics($filterSetName, $optParams = [])
  {
    $params = ['filterSetName' => $filterSetName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListImpressionMetricsResponse::class);
  }
}


class_alias(BiddersFilterSetsImpressionMetrics::class, 'Google_Service_AdExchangeBuyerII_Resource_BiddersFilterSetsImpressionMetrics');
