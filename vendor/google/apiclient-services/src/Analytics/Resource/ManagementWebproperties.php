<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\Webproperties;
use Google\Service\Analytics\Webproperty;


class ManagementWebproperties extends \Google\Service\Resource
{
  
  public function get($accountId, $webPropertyId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Webproperty::class);
  }
  
  public function insert($accountId, Webproperty $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Webproperty::class);
  }
  
  public function listManagementWebproperties($accountId, $optParams = [])
  {
    $params = ['accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Webproperties::class);
  }
  
  public function patch($accountId, $webPropertyId, Webproperty $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Webproperty::class);
  }
  
  public function update($accountId, $webPropertyId, Webproperty $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Webproperty::class);
  }
}


class_alias(ManagementWebproperties::class, 'Google_Service_Analytics_Resource_ManagementWebproperties');
