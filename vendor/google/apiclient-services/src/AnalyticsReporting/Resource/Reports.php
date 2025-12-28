<?php


namespace Google\Service\AnalyticsReporting\Resource;

use Google\Service\AnalyticsReporting\GetReportsRequest;
use Google\Service\AnalyticsReporting\GetReportsResponse;


class Reports extends \Google\Service\Resource
{
  
  public function batchGet(GetReportsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchGet', [$params], GetReportsResponse::class);
  }
}


class_alias(Reports::class, 'Google_Service_AnalyticsReporting_Resource_Reports');
