<?php


namespace Google\Service\CloudSupport;

class SearchCaseClassificationsResponse extends \Google\Collection
{
  protected $collection_key = 'caseClassifications';
  protected $caseClassificationsType = CaseClassification::class;
  protected $caseClassificationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCaseClassifications($caseClassifications)
  {
    $this->caseClassifications = $caseClassifications;
  }
  
  public function getCaseClassifications()
  {
    return $this->caseClassifications;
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


class_alias(SearchCaseClassificationsResponse::class, 'Google_Service_CloudSupport_SearchCaseClassificationsResponse');
