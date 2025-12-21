<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2CompleteQueryResponse extends \Google\Collection
{
  protected $collection_key = 'recentSearchResults';
  protected $attributeResultsType = GoogleCloudRetailV2CompleteQueryResponseAttributeResult::class;
  protected $attributeResultsDataType = 'map';
  
  public $attributionToken;
  protected $completionResultsType = GoogleCloudRetailV2CompleteQueryResponseCompletionResult::class;
  protected $completionResultsDataType = 'array';
  protected $recentSearchResultsType = GoogleCloudRetailV2CompleteQueryResponseRecentSearchResult::class;
  protected $recentSearchResultsDataType = 'array';

  
  public function setAttributeResults($attributeResults)
  {
    $this->attributeResults = $attributeResults;
  }
  
  public function getAttributeResults()
  {
    return $this->attributeResults;
  }
  
  public function setAttributionToken($attributionToken)
  {
    $this->attributionToken = $attributionToken;
  }
  
  public function getAttributionToken()
  {
    return $this->attributionToken;
  }
  
  public function setCompletionResults($completionResults)
  {
    $this->completionResults = $completionResults;
  }
  
  public function getCompletionResults()
  {
    return $this->completionResults;
  }
  
  public function setRecentSearchResults($recentSearchResults)
  {
    $this->recentSearchResults = $recentSearchResults;
  }
  
  public function getRecentSearchResults()
  {
    return $this->recentSearchResults;
  }
}


class_alias(GoogleCloudRetailV2CompleteQueryResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2CompleteQueryResponse');
