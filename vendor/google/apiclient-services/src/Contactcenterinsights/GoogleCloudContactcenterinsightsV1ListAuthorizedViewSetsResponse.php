<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListAuthorizedViewSetsResponse extends \Google\Collection
{
  protected $collection_key = 'authorizedViewSets';
  protected $authorizedViewSetsType = GoogleCloudContactcenterinsightsV1AuthorizedViewSet::class;
  protected $authorizedViewSetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAuthorizedViewSets($authorizedViewSets)
  {
    $this->authorizedViewSets = $authorizedViewSets;
  }
  
  public function getAuthorizedViewSets()
  {
    return $this->authorizedViewSets;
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


class_alias(GoogleCloudContactcenterinsightsV1ListAuthorizedViewSetsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListAuthorizedViewSetsResponse');
