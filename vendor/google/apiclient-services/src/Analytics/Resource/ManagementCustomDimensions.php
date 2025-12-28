<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\CustomDimension;
use Google\Service\Analytics\CustomDimensions;


class ManagementCustomDimensions extends \Google\Service\Resource
{
  
  public function get($accountId, $webPropertyId, $customDimensionId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'customDimensionId' => $customDimensionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CustomDimension::class);
  }
  
  public function insert($accountId, $webPropertyId, CustomDimension $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CustomDimension::class);
  }
  
  public function listManagementCustomDimensions($accountId, $webPropertyId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CustomDimensions::class);
  }
  
  public function patch($accountId, $webPropertyId, $customDimensionId, CustomDimension $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'customDimensionId' => $customDimensionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CustomDimension::class);
  }
  
  public function update($accountId, $webPropertyId, $customDimensionId, CustomDimension $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'customDimensionId' => $customDimensionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], CustomDimension::class);
  }
}


class_alias(ManagementCustomDimensions::class, 'Google_Service_Analytics_Resource_ManagementCustomDimensions');
