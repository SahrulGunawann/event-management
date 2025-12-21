<?php


namespace Google\Service\DeveloperConnect\Resource;

use Google\Service\DeveloperConnect\FetchAccessTokenRequest;
use Google\Service\DeveloperConnect\FetchAccessTokenResponse;
use Google\Service\DeveloperConnect\FinishOAuthResponse;
use Google\Service\DeveloperConnect\ListUsersResponse;
use Google\Service\DeveloperConnect\Operation;
use Google\Service\DeveloperConnect\StartOAuthResponse;
use Google\Service\DeveloperConnect\User;


class ProjectsLocationsAccountConnectorsUsers extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function deleteSelf($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('deleteSelf', [$params], Operation::class);
  }
  
  public function fetchAccessToken($accountConnector, FetchAccessTokenRequest $postBody, $optParams = [])
  {
    $params = ['accountConnector' => $accountConnector, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('fetchAccessToken', [$params], FetchAccessTokenResponse::class);
  }
  
  public function fetchSelf($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('fetchSelf', [$params], User::class);
  }
  
  public function finishOAuthFlow($accountConnector, $optParams = [])
  {
    $params = ['accountConnector' => $accountConnector];
    $params = array_merge($params, $optParams);
    return $this->call('finishOAuthFlow', [$params], FinishOAuthResponse::class);
  }
  
  public function listProjectsLocationsAccountConnectorsUsers($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListUsersResponse::class);
  }
  
  public function startOAuthFlow($accountConnector, $optParams = [])
  {
    $params = ['accountConnector' => $accountConnector];
    $params = array_merge($params, $optParams);
    return $this->call('startOAuthFlow', [$params], StartOAuthResponse::class);
  }
}


class_alias(ProjectsLocationsAccountConnectorsUsers::class, 'Google_Service_DeveloperConnect_Resource_ProjectsLocationsAccountConnectorsUsers');
