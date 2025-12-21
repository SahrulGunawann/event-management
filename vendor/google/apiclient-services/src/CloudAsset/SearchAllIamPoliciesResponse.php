<?php


namespace Google\Service\CloudAsset;

class SearchAllIamPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $nextPageToken;
  protected $resultsType = IamPolicySearchResult::class;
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


class_alias(SearchAllIamPoliciesResponse::class, 'Google_Service_CloudAsset_SearchAllIamPoliciesResponse');
