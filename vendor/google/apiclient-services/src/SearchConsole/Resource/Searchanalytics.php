<?php


namespace Google\Service\SearchConsole\Resource;

use Google\Service\SearchConsole\SearchAnalyticsQueryRequest;
use Google\Service\SearchConsole\SearchAnalyticsQueryResponse;


class Searchanalytics extends \Google\Service\Resource
{
  
  public function query($siteUrl, SearchAnalyticsQueryRequest $postBody, $optParams = [])
  {
    $params = ['siteUrl' => $siteUrl, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('query', [$params], SearchAnalyticsQueryResponse::class);
  }
}


class_alias(Searchanalytics::class, 'Google_Service_SearchConsole_Resource_Searchanalytics');
