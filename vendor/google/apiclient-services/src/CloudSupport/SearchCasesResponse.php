<?php


namespace Google\Service\CloudSupport;

class SearchCasesResponse extends \Google\Collection
{
  protected $collection_key = 'cases';
  protected $casesType = CloudsupportCase::class;
  protected $casesDataType = 'array';
  
  public $nextPageToken;

  
  public function setCases($cases)
  {
    $this->cases = $cases;
  }
  
  public function getCases()
  {
    return $this->cases;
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


class_alias(SearchCasesResponse::class, 'Google_Service_CloudSupport_SearchCasesResponse');
