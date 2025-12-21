<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $appliedControls;
  
  public $attributionToken;
  protected $conversationalSearchResultType = GoogleCloudRetailV2SearchResponseConversationalSearchResult::class;
  protected $conversationalSearchResultDataType = '';
  
  public $correctedQuery;
  protected $experimentInfoType = GoogleCloudRetailV2ExperimentInfo::class;
  protected $experimentInfoDataType = 'array';
  protected $facetsType = GoogleCloudRetailV2SearchResponseFacet::class;
  protected $facetsDataType = 'array';
  protected $invalidConditionBoostSpecsType = GoogleCloudRetailV2SearchRequestBoostSpecConditionBoostSpec::class;
  protected $invalidConditionBoostSpecsDataType = 'array';
  
  public $nextPageToken;
  protected $pinControlMetadataType = GoogleCloudRetailV2PinControlMetadata::class;
  protected $pinControlMetadataDataType = '';
  protected $queryExpansionInfoType = GoogleCloudRetailV2SearchResponseQueryExpansionInfo::class;
  protected $queryExpansionInfoDataType = '';
  
  public $redirectUri;
  protected $resultsType = GoogleCloudRetailV2SearchResponseSearchResult::class;
  protected $resultsDataType = 'array';
  protected $tileNavigationResultType = GoogleCloudRetailV2SearchResponseTileNavigationResult::class;
  protected $tileNavigationResultDataType = '';
  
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
  
  public function setConversationalSearchResult(GoogleCloudRetailV2SearchResponseConversationalSearchResult $conversationalSearchResult)
  {
    $this->conversationalSearchResult = $conversationalSearchResult;
  }
  
  public function getConversationalSearchResult()
  {
    return $this->conversationalSearchResult;
  }
  
  public function setCorrectedQuery($correctedQuery)
  {
    $this->correctedQuery = $correctedQuery;
  }
  
  public function getCorrectedQuery()
  {
    return $this->correctedQuery;
  }
  
  public function setExperimentInfo($experimentInfo)
  {
    $this->experimentInfo = $experimentInfo;
  }
  
  public function getExperimentInfo()
  {
    return $this->experimentInfo;
  }
  
  public function setFacets($facets)
  {
    $this->facets = $facets;
  }
  
  public function getFacets()
  {
    return $this->facets;
  }
  
  public function setInvalidConditionBoostSpecs($invalidConditionBoostSpecs)
  {
    $this->invalidConditionBoostSpecs = $invalidConditionBoostSpecs;
  }
  
  public function getInvalidConditionBoostSpecs()
  {
    return $this->invalidConditionBoostSpecs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPinControlMetadata(GoogleCloudRetailV2PinControlMetadata $pinControlMetadata)
  {
    $this->pinControlMetadata = $pinControlMetadata;
  }
  
  public function getPinControlMetadata()
  {
    return $this->pinControlMetadata;
  }
  
  public function setQueryExpansionInfo(GoogleCloudRetailV2SearchResponseQueryExpansionInfo $queryExpansionInfo)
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
  
  public function setTileNavigationResult(GoogleCloudRetailV2SearchResponseTileNavigationResult $tileNavigationResult)
  {
    $this->tileNavigationResult = $tileNavigationResult;
  }
  
  public function getTileNavigationResult()
  {
    return $this->tileNavigationResult;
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


class_alias(GoogleCloudRetailV2SearchResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchResponse');
