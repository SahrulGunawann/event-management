<?php


namespace Google\Service\CloudDataplex\Resource;

use Google\Service\CloudDataplex\DataplexEmpty;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1CancelMetadataJobRequest;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1ListMetadataJobsResponse;
use Google\Service\CloudDataplex\GoogleCloudDataplexV1MetadataJob;
use Google\Service\CloudDataplex\GoogleLongrunningOperation;


class ProjectsLocationsMetadataJobs extends \Google\Service\Resource
{
  
  public function cancel($name, GoogleCloudDataplexV1CancelMetadataJobRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], DataplexEmpty::class);
  }
  
  public function create($parent, GoogleCloudDataplexV1MetadataJob $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDataplexV1MetadataJob::class);
  }
  
  public function listProjectsLocationsMetadataJobs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDataplexV1ListMetadataJobsResponse::class);
  }
}


class_alias(ProjectsLocationsMetadataJobs::class, 'Google_Service_CloudDataplex_Resource_ProjectsLocationsMetadataJobs');
