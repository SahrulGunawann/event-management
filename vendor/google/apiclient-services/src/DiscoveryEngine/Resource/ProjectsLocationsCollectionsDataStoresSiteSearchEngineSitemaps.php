<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1FetchSitemapsResponse;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1Sitemap;
use Google\Service\DiscoveryEngine\GoogleLongrunningOperation;


class ProjectsLocationsCollectionsDataStoresSiteSearchEngineSitemaps extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDiscoveryengineV1Sitemap $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function fetch($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('fetch', [$params], GoogleCloudDiscoveryengineV1FetchSitemapsResponse::class);
  }
}


class_alias(ProjectsLocationsCollectionsDataStoresSiteSearchEngineSitemaps::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsCollectionsDataStoresSiteSearchEngineSitemaps');
