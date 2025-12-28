<?php


namespace Google\Service\ContainerAnalysis\Resource;

use Google\Service\ContainerAnalysis\ListScanConfigsResponse;
use Google\Service\ContainerAnalysis\ScanConfig;


class ProjectsScanConfigs extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ScanConfig::class);
  }
  
  public function listProjectsScanConfigs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListScanConfigsResponse::class);
  }
  
  public function update($name, ScanConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], ScanConfig::class);
  }
}


class_alias(ProjectsScanConfigs::class, 'Google_Service_ContainerAnalysis_Resource_ProjectsScanConfigs');
