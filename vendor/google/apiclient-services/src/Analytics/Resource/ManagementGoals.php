<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\Goal;
use Google\Service\Analytics\Goals;


class ManagementGoals extends \Google\Service\Resource
{
  
  public function get($accountId, $webPropertyId, $profileId, $goalId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'profileId' => $profileId, 'goalId' => $goalId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Goal::class);
  }
  
  public function insert($accountId, $webPropertyId, $profileId, Goal $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Goal::class);
  }
  
  public function listManagementGoals($accountId, $webPropertyId, $profileId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Goals::class);
  }
  
  public function patch($accountId, $webPropertyId, $profileId, $goalId, Goal $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'profileId' => $profileId, 'goalId' => $goalId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Goal::class);
  }
  
  public function update($accountId, $webPropertyId, $profileId, $goalId, Goal $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId, 'profileId' => $profileId, 'goalId' => $goalId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Goal::class);
  }
}


class_alias(ManagementGoals::class, 'Google_Service_Analytics_Resource_ManagementGoals');
