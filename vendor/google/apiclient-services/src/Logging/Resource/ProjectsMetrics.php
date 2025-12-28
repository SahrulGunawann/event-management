<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\ListLogMetricsResponse;
use Google\Service\Logging\LogMetric;
use Google\Service\Logging\LoggingEmpty;


class ProjectsMetrics extends \Google\Service\Resource
{
  
  public function create($parent, LogMetric $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], LogMetric::class);
  }
  
  public function delete($metricName, $optParams = [])
  {
    $params = ['metricName' => $metricName];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], LoggingEmpty::class);
  }
  
  public function get($metricName, $optParams = [])
  {
    $params = ['metricName' => $metricName];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], LogMetric::class);
  }
  
  public function listProjectsMetrics($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLogMetricsResponse::class);
  }
  
  public function update($metricName, LogMetric $postBody, $optParams = [])
  {
    $params = ['metricName' => $metricName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], LogMetric::class);
  }
}


class_alias(ProjectsMetrics::class, 'Google_Service_Logging_Resource_ProjectsMetrics');
