<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\GoogleCloudApihubV1CollectApiDataRequest;
use Google\Service\APIhub\GoogleCloudApihubV1LookupRuntimeProjectAttachmentResponse;
use Google\Service\APIhub\GoogleCloudApihubV1RetrieveApiViewsResponse;
use Google\Service\APIhub\GoogleCloudApihubV1SearchResourcesRequest;
use Google\Service\APIhub\GoogleCloudApihubV1SearchResourcesResponse;
use Google\Service\APIhub\GoogleCloudLocationListLocationsResponse;
use Google\Service\APIhub\GoogleCloudLocationLocation;
use Google\Service\APIhub\GoogleLongrunningOperation;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function collectApiData($location, GoogleCloudApihubV1CollectApiDataRequest $postBody, $optParams = [])
  {
    $params = ['location' => $location, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('collectApiData', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudLocationLocation::class);
  }
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudLocationListLocationsResponse::class);
  }
  
  public function lookupRuntimeProjectAttachment($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('lookupRuntimeProjectAttachment', [$params], GoogleCloudApihubV1LookupRuntimeProjectAttachmentResponse::class);
  }
  
  public function retrieveApiViews($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('retrieveApiViews', [$params], GoogleCloudApihubV1RetrieveApiViewsResponse::class);
  }
  
  public function searchResources($location, GoogleCloudApihubV1SearchResourcesRequest $postBody, $optParams = [])
  {
    $params = ['location' => $location, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('searchResources', [$params], GoogleCloudApihubV1SearchResourcesResponse::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_APIhub_Resource_ProjectsLocations');
