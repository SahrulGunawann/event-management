<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\CustomMetric;
use Google\Service\Analytics\CustomMetrics;


class ManagementCustomMetrics extends \Google\Service\Resource
{
  
  public function get($accountId, $webPropertyId, $customMetricId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'customMetricId' => $customMetricId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CustomMetric::class);
  }
  
  public function insert($accountId, $webPropertyId, CustomMetric $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CustomMetric::class);
  }
  
  public function listManagementCustomMetrics($accountId, $webPropertyId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CustomMetrics::class);
  }
  
  public function patch($accountId, $webPropertyId, $customMetricId, CustomMetric $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'customMetricId' => $customMetricId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CustomMetric::class);
  }
  
  public function update($accountId, $webPropertyId, $customMetricId, CustomMetric $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'customMetricId' => $customMetricId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], CustomMetric::class);
  }
}


class_alias(ManagementCustomMetrics::class, 'Google_Service_Analytics_Resource_ManagementCustomMetrics');
