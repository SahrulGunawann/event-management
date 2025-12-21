<?php


namespace Google\Service\DataCatalog\Resource;

use Google\Service\DataCatalog\DatacatalogEmpty;
use Google\Service\DataCatalog\GoogleCloudDatacatalogV1ListTagsResponse;
use Google\Service\DataCatalog\GoogleCloudDatacatalogV1ReconcileTagsRequest;
use Google\Service\DataCatalog\GoogleCloudDatacatalogV1Tag;
use Google\Service\DataCatalog\Operation;


class ProjectsLocationsEntryGroupsEntriesTags extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudDatacatalogV1Tag $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudDatacatalogV1Tag::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], DatacatalogEmpty::class);
  }
  
  public function listProjectsLocationsEntryGroupsEntriesTags($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDatacatalogV1ListTagsResponse::class);
  }
  
  public function patch($name, GoogleCloudDatacatalogV1Tag $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudDatacatalogV1Tag::class);
  }
  
  public function reconcile($parent, GoogleCloudDatacatalogV1ReconcileTagsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reconcile', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsEntryGroupsEntriesTags::class, 'Google_Service_DataCatalog_Resource_ProjectsLocationsEntryGroupsEntriesTags');
