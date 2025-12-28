<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchResponse extends \Google\Collection
{
  
  public const SEMANTIC_STATE_SEMANTIC_STATE_UNSPECIFIED = 'SEMANTIC_STATE_UNSPECIFIED';
  
  public const SEMANTIC_STATE_DISABLED = 'DISABLED';
  
  public const SEMANTIC_STATE_ENABLED = 'ENABLED';
  protected $collection_key = 'searchLinkPromotions';
  
  public $attributionToken;
  
  public $correctedQuery;
  protected $facetsType = GoogleCloudDiscoveryengineV1SearchResponseFacet::class;
  protected $facetsDataType = 'array';
  
  public $nextPageToken;
  protected $queryExpansionInfoType = GoogleCloudDiscoveryengineV1SearchResponseQueryExpansionInfo::class;
  protected $queryExpansionInfoDataType = '';
  
  public $redirectUri;
  protected $resultsType = GoogleCloudDiscoveryengineV1SearchResponseSearchResult::class;
  protected $resultsDataType = 'array';
  protected $searchLinkPromotionsType = GoogleCloudDiscoveryengineV1SearchLinkPromotion::class;
  protected $searchLinkPromotionsDataType = 'array';
  
  public $semanticState;
  protected $sessionInfoType = GoogleCloudDiscoveryengineV1SearchResponseSessionInfo::class;
  protected $sessionInfoDataType = '';
  protected $summaryType = GoogleCloudDiscoveryengineV1SearchResponseSummary::class;
  protected $summaryDataType = '';
  
  public $totalSize;

  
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
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQueryExpansionInfo(GoogleCloudDiscoveryengineV1SearchResponseQueryExpansionInfo $queryExpansionInfo)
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
  
  public function setSearchLinkPromotions($searchLinkPromotions)
  {
    $this->searchLinkPromotions = $searchLinkPromotions;
  }
  
  public function getSearchLinkPromotions()
  {
    return $this->searchLinkPromotions;
  }
  
  public function setSemanticState($semanticState)
  {
    $this->semanticState = $semanticState;
  }
  
  public function getSemanticState()
  {
    return $this->semanticState;
  }
  
  public function setSessionInfo(GoogleCloudDiscoveryengineV1SearchResponseSessionInfo $sessionInfo)
  {
    $this->sessionInfo = $sessionInfo;
  }
  
  public function getSessionInfo()
  {
    return $this->sessionInfo;
  }
  
  public function setSummary(GoogleCloudDiscoveryengineV1SearchResponseSummary $summary)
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


class_alias(GoogleCloudDiscoveryengineV1SearchResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchResponse');
