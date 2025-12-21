<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListViewsResponse extends \Google\Collection
{
  protected $collection_key = 'views';
  
  public $nextPageToken;
  protected $viewsType = GoogleCloudContactcenterinsightsV1View::class;
  protected $viewsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setViews($views)
  {
    $this->views = $views;
  }
  
  public function getViews()
  {
    return $this->views;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ListViewsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListViewsResponse');
