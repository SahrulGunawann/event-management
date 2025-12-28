<?php


namespace Google\Service\DeveloperConnect\Resource;

use Google\Service\DeveloperConnect\DeveloperconnectEmpty;
use Google\Service\DeveloperConnect\FetchGitRefsResponse;
use Google\Service\DeveloperConnect\FetchReadTokenRequest;
use Google\Service\DeveloperConnect\FetchReadTokenResponse;
use Google\Service\DeveloperConnect\FetchReadWriteTokenRequest;
use Google\Service\DeveloperConnect\FetchReadWriteTokenResponse;
use Google\Service\DeveloperConnect\GitRepositoryLink;
use Google\Service\DeveloperConnect\ListGitRepositoryLinksResponse;
use Google\Service\DeveloperConnect\Operation;
use Google\Service\DeveloperConnect\ProcessBitbucketCloudWebhookRequest;
use Google\Service\DeveloperConnect\ProcessBitbucketDataCenterWebhookRequest;
use Google\Service\DeveloperConnect\ProcessGitLabEnterpriseWebhookRequest;
use Google\Service\DeveloperConnect\ProcessGitLabWebhookRequest;


class ProjectsLocationsConnectionsGitRepositoryLinks extends \Google\Service\Resource
{
  
  public function create($parent, GitRepositoryLink $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function fetchGitRefs($gitRepositoryLink, $optParams = [])
  {
    $params = ['gitRepositoryLink' => $gitRepositoryLink];
    $params = array_merge($params, $optParams);
    return $this->call('fetchGitRefs', [$params], FetchGitRefsResponse::class);
  }
  
  public function fetchReadToken($gitRepositoryLink, FetchReadTokenRequest $postBody, $optParams = [])
  {
    $params = ['gitRepositoryLink' => $gitRepositoryLink, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('fetchReadToken', [$params], FetchReadTokenResponse::class);
  }
  
  public function fetchReadWriteToken($gitRepositoryLink, FetchReadWriteTokenRequest $postBody, $optParams = [])
  {
    $params = ['gitRepositoryLink' => $gitRepositoryLink, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('fetchReadWriteToken', [$params], FetchReadWriteTokenResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GitRepositoryLink::class);
  }
  
  public function listProjectsLocationsConnectionsGitRepositoryLinks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGitRepositoryLinksResponse::class);
  }
  
  public function processBitbucketCloudWebhook($name, ProcessBitbucketCloudWebhookRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('processBitbucketCloudWebhook', [$params], DeveloperconnectEmpty::class);
  }
  
  public function processBitbucketDataCenterWebhook($name, ProcessBitbucketDataCenterWebhookRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('processBitbucketDataCenterWebhook', [$params], DeveloperconnectEmpty::class);
  }
  
  public function processGitLabEnterpriseWebhook($name, ProcessGitLabEnterpriseWebhookRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('processGitLabEnterpriseWebhook', [$params], DeveloperconnectEmpty::class);
  }
  
  public function processGitLabWebhook($name, ProcessGitLabWebhookRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('processGitLabWebhook', [$params], DeveloperconnectEmpty::class);
  }
}


class_alias(ProjectsLocationsConnectionsGitRepositoryLinks::class, 'Google_Service_DeveloperConnect_Resource_ProjectsLocationsConnectionsGitRepositoryLinks');
