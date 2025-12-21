<?php


namespace Google\Service\YouTubeAnalytics\Resource;

use Google\Service\YouTubeAnalytics\QueryResponse;


class Reports extends \Google\Service\Resource
{
  
  public function query($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('query', [$params], QueryResponse::class);
  }
}


class_alias(Reports::class, 'Google_Service_YouTubeAnalytics_Resource_Reports');
