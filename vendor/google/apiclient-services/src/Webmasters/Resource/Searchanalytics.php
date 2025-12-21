<?php


namespace Google\Service\Webmasters\Resource;

use Google\Service\Webmasters\SearchAnalyticsQueryRequest;
use Google\Service\Webmasters\SearchAnalyticsQueryResponse;


class Searchanalytics extends \Google\Service\Resource
{
  
  public function query($siteUrl, SearchAnalyticsQueryRequest $postBody, $optParams = [])
  {
    $params = ['siteUrl' => $siteUrl, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('query', [$params], SearchAnalyticsQueryResponse::class);
  }
}


class_alias(Searchanalytics::class, 'Google_Service_Webmasters_Resource_Searchanalytics');
