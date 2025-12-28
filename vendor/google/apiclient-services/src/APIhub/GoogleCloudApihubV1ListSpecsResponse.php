<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListSpecsResponse extends \Google\Collection
{
  protected $collection_key = 'specs';
  
  public $nextPageToken;
  protected $specsType = GoogleCloudApihubV1Spec::class;
  protected $specsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSpecs($specs)
  {
    $this->specs = $specs;
  }
  
  public function getSpecs()
  {
    return $this->specs;
  }
}


class_alias(GoogleCloudApihubV1ListSpecsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListSpecsResponse');
