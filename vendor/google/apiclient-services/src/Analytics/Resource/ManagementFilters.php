<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\Filter;
use Google\Service\Analytics\Filters;


class ManagementFilters extends \Google\Service\Resource
{
  
  public function delete($accountId, $filterId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'filterId' => $filterId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Filter::class);
  }
  
  public function get($accountId, $filterId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'filterId' => $filterId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Filter::class);
  }
  
  public function insert($accountId, Filter $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Filter::class);
  }
  
  public function listManagementFilters($accountId, $optParams = [])
  {
    $params = ['accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Filters::class);
  }
  
  public function patch($accountId, $filterId, Filter $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'filterId' => $filterId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Filter::class);
  }
  
  public function update($accountId, $filterId, Filter $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'filterId' => $filterId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Filter::class);
  }
}


class_alias(ManagementFilters::class, 'Google_Service_Analytics_Resource_ManagementFilters');
