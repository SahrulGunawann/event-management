<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1SearchAuthorizedViewsResponse extends \Google\Collection
{
  protected $collection_key = 'authorizedViews';
  protected $authorizedViewsType = GoogleCloudContactcenterinsightsV1AuthorizedView::class;
  protected $authorizedViewsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAuthorizedViews($authorizedViews)
  {
    $this->authorizedViews = $authorizedViews;
  }
  
  public function getAuthorizedViews()
  {
    return $this->authorizedViews;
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


class_alias(GoogleCloudContactcenterinsightsV1SearchAuthorizedViewsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1SearchAuthorizedViewsResponse');
