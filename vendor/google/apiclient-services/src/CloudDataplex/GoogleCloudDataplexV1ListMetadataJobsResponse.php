<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListMetadataJobsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $metadataJobsType = GoogleCloudDataplexV1MetadataJob::class;
  protected $metadataJobsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setMetadataJobs($metadataJobs)
  {
    $this->metadataJobs = $metadataJobs;
  }
  
  public function getMetadataJobs()
  {
    return $this->metadataJobs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachableLocations($unreachableLocations)
  {
    $this->unreachableLocations = $unreachableLocations;
  }
  
  public function getUnreachableLocations()
  {
    return $this->unreachableLocations;
  }
}


class_alias(GoogleCloudDataplexV1ListMetadataJobsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListMetadataJobsResponse');
