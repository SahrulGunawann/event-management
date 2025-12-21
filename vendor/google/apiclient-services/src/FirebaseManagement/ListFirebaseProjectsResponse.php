<?php


namespace Google\Service\FirebaseManagement;

class ListFirebaseProjectsResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $nextPageToken;
  protected $resultsType = FirebaseProject::class;
  protected $resultsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(ListFirebaseProjectsResponse::class, 'Google_Service_FirebaseManagement_ListFirebaseProjectsResponse');
