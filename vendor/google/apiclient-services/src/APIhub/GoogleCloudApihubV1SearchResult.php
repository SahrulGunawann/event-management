<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1SearchResult extends \Google\Model
{
  protected $resourceType = GoogleCloudApihubV1ApiHubResource::class;
  protected $resourceDataType = '';

  
  public function setResource(GoogleCloudApihubV1ApiHubResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GoogleCloudApihubV1SearchResult::class, 'Google_Service_APIhub_GoogleCloudApihubV1SearchResult');
