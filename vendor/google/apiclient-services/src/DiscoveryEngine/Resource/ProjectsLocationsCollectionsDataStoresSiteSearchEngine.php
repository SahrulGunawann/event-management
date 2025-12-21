<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1BatchVerifyTargetSitesRequest;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1DisableAdvancedSiteSearchRequest;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1EnableAdvancedSiteSearchRequest;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1FetchDomainVerificationStatusResponse;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1RecrawlUrisRequest;
use Google\Service\DiscoveryEngine\GoogleLongrunningOperation;


class ProjectsLocationsCollectionsDataStoresSiteSearchEngine extends \Google\Service\Resource
{
  
  public function batchVerifyTargetSites($parent, GoogleCloudDiscoveryengineV1BatchVerifyTargetSitesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchVerifyTargetSites', [$params], GoogleLongrunningOperation::class);
  }
  
  public function disableAdvancedSiteSearch($siteSearchEngine, GoogleCloudDiscoveryengineV1DisableAdvancedSiteSearchRequest $postBody, $optParams = [])
  {
    $params = ['siteSearchEngine' => $siteSearchEngine, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('disableAdvancedSiteSearch', [$params], GoogleLongrunningOperation::class);
  }
  
  public function enableAdvancedSiteSearch($siteSearchEngine, GoogleCloudDiscoveryengineV1EnableAdvancedSiteSearchRequest $postBody, $optParams = [])
  {
    $params = ['siteSearchEngine' => $siteSearchEngine, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('enableAdvancedSiteSearch', [$params], GoogleLongrunningOperation::class);
  }
  
  public function fetchDomainVerificationStatus($siteSearchEngine, $optParams = [])
  {
    $params = ['siteSearchEngine' => $siteSearchEngine];
    $params = array_merge($params, $optParams);
    return $this->call('fetchDomainVerificationStatus', [$params], GoogleCloudDiscoveryengineV1FetchDomainVerificationStatusResponse::class);
  }
  
  public function recrawlUris($siteSearchEngine, GoogleCloudDiscoveryengineV1RecrawlUrisRequest $postBody, $optParams = [])
  {
    $params = ['siteSearchEngine' => $siteSearchEngine, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('recrawlUris', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsCollectionsDataStoresSiteSearchEngine::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsCollectionsDataStoresSiteSearchEngine');
