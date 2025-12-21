<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListSavedQueriesResponse extends \Google\Collection
{
  protected $collection_key = 'savedQueries';
  
  public $nextPageToken;
  protected $savedQueriesType = GoogleCloudAiplatformV1SavedQuery::class;
  protected $savedQueriesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSavedQueries($savedQueries)
  {
    $this->savedQueries = $savedQueries;
  }
  
  public function getSavedQueries()
  {
    return $this->savedQueries;
  }
}


class_alias(GoogleCloudAiplatformV1ListSavedQueriesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListSavedQueriesResponse');
