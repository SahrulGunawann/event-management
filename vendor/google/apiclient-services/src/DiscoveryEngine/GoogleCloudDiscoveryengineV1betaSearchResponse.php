<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $appliedControls;
  
  public $attributionToken;
  
  public $correctedQuery;
  protected $facetsType = GoogleCloudDiscoveryengineV1betaSearchResponseFacet::class;
  protected $facetsDataType = 'array';
  protected $geoSearchDebugInfoType = GoogleCloudDiscoveryengineV1betaSearchResponseGeoSearchDebugInfo::class;
  protected $geoSearchDebugInfoDataType = 'array';
  protected $guidedSearchResultType = GoogleCloudDiscoveryengineV1betaSearchResponseGuidedSearchResult::class;
  protected $guidedSearchResultDataType = '';
  
  public $nextPageToken;
  protected $queryExpansionInfoType = GoogleCloudDiscoveryengineV1betaSearchResponseQueryExpansionInfo::class;
  protected $queryExpansionInfoDataType = '';
  
  public $redirectUri;
  protected $resultsType = GoogleCloudDiscoveryengineV1betaSearchResponseSearchResult::class;
  protected $resultsDataType = 'array';
  protected $summaryType = GoogleCloudDiscoveryengineV1betaSearchResponseSummary::class;
  protected $summaryDataType = '';
  
  public $totalSize;

  
  public function setAppliedControls($appliedControls)
  {
    $this->appliedControls = $appliedControls;
  }
  
  public function getAppliedControls()
  {
    return $this->appliedControls;
  }
  
  public function setAttributionToken($attributionToken)
  {
    $this->attributionToken = $attributionToken;
  }
  
  public function getAttributionToken()
  {
    return $this->attributionToken;
  }
  
  public function setCorrectedQuery($correctedQuery)
  {
    $this->correctedQuery = $correctedQuery;
  }
  
  public function getCorrectedQuery()
  {
    return $this->correctedQuery;
  }
  
  public function setFacets($facets)
  {
    $this->facets = $facets;
  }
  
  public function getFacets()
  {
    return $this->facets;
  }
  
  public function setGeoSearchDebugInfo($geoSearchDebugInfo)
  {
    $this->geoSearchDebugInfo = $geoSearchDebugInfo;
  }
  
  public function getGeoSearchDebugInfo()
  {
    return $this->geoSearchDebugInfo;
  }
  
  public function setGuidedSearchResult(GoogleCloudDiscoveryengineV1betaSearchResponseGuidedSearchResult $guidedSearchResult)
  {
    $this->guidedSearchResult = $guidedSearchResult;
  }
  
  public function getGuidedSearchResult()
  {
    return $this->guidedSearchResult;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQueryExpansionInfo(GoogleCloudDiscoveryengineV1betaSearchResponseQueryExpansionInfo $queryExpansionInfo)
  {
    $this->queryExpansionInfo = $queryExpansionInfo;
  }
  
  public function getQueryExpansionInfo()
  {
    return $this->queryExpansionInfo;
  }
  
  public function setRedirectUri($redirectUri)
  {
    $this->redirectUri = $redirectUri;
  }
  
  public function getRedirectUri()
  {
    return $this->redirectUri;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setSummary(GoogleCloudDiscoveryengineV1betaSearchResponseSummary $summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaSearchResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchResponse');
