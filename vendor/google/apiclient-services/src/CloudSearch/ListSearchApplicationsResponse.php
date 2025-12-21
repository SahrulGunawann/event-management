<?php


namespace Google\Service\CloudSearch;

class ListSearchApplicationsResponse extends \Google\Collection
{
  protected $collection_key = 'searchApplications';
  
  public $nextPageToken;
  protected $searchApplicationsType = SearchApplication::class;
  protected $searchApplicationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSearchApplications($searchApplications)
  {
    $this->searchApplications = $searchApplications;
  }
  
  public function getSearchApplications()
  {
    return $this->searchApplications;
  }
}


class_alias(ListSearchApplicationsResponse::class, 'Google_Service_CloudSearch_ListSearchApplicationsResponse');
