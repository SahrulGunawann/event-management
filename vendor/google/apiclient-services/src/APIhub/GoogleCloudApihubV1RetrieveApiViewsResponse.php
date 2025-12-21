<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1RetrieveApiViewsResponse extends \Google\Collection
{
  protected $collection_key = 'apiViews';
  protected $apiViewsType = GoogleCloudApihubV1ApiView::class;
  protected $apiViewsDataType = 'array';
  
  public $nextPageToken;

  
  public function setApiViews($apiViews)
  {
    $this->apiViews = $apiViews;
  }
  
  public function getApiViews()
  {
    return $this->apiViews;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudApihubV1RetrieveApiViewsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1RetrieveApiViewsResponse');
