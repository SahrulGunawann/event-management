<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ServicesSearchSearchAds360FieldsResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $nextPageToken;
  protected $resultsType = GoogleAdsSearchads360V0ResourcesSearchAds360Field::class;
  protected $resultsDataType = 'array';
  
  public $totalResultsCount;

  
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
  
  public function setTotalResultsCount($totalResultsCount)
  {
    $this->totalResultsCount = $totalResultsCount;
  }
  
  public function getTotalResultsCount()
  {
    return $this->totalResultsCount;
  }
}


class_alias(GoogleAdsSearchads360V0ServicesSearchSearchAds360FieldsResponse::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ServicesSearchSearchAds360FieldsResponse');
