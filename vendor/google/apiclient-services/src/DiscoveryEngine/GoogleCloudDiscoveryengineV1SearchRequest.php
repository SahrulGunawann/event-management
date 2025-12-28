<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchRequest extends \Google\Collection
{
  
  public const RANKING_EXPRESSION_BACKEND_RANKING_EXPRESSION_BACKEND_UNSPECIFIED = 'RANKING_EXPRESSION_BACKEND_UNSPECIFIED';
  
  public const RANKING_EXPRESSION_BACKEND_BYOE = 'BYOE';
  
  public const RANKING_EXPRESSION_BACKEND_CLEARBOX = 'CLEARBOX';
  
  public const RANKING_EXPRESSION_BACKEND_RANK_BY_EMBEDDING = 'RANK_BY_EMBEDDING';
  
  public const RANKING_EXPRESSION_BACKEND_RANK_BY_FORMULA = 'RANK_BY_FORMULA';
  
  public const RELEVANCE_THRESHOLD_RELEVANCE_THRESHOLD_UNSPECIFIED = 'RELEVANCE_THRESHOLD_UNSPECIFIED';
  
  public const RELEVANCE_THRESHOLD_LOWEST = 'LOWEST';
  
  public const RELEVANCE_THRESHOLD_LOW = 'LOW';
  
  public const RELEVANCE_THRESHOLD_MEDIUM = 'MEDIUM';
  
  public const RELEVANCE_THRESHOLD_HIGH = 'HIGH';
  protected $collection_key = 'pageCategories';
  protected $boostSpecType = GoogleCloudDiscoveryengineV1SearchRequestBoostSpec::class;
  protected $boostSpecDataType = '';
  
  public $branch;
  
  public $canonicalFilter;
  protected $contentSearchSpecType = GoogleCloudDiscoveryengineV1SearchRequestContentSearchSpec::class;
  protected $contentSearchSpecDataType = '';
  protected $crowdingSpecsType = GoogleCloudDiscoveryengineV1SearchRequestCrowdingSpec::class;
  protected $crowdingSpecsDataType = 'array';
  protected $dataStoreSpecsType = GoogleCloudDiscoveryengineV1SearchRequestDataStoreSpec::class;
  protected $dataStoreSpecsDataType = 'array';
  protected $displaySpecType = GoogleCloudDiscoveryengineV1SearchRequestDisplaySpec::class;
  protected $displaySpecDataType = '';
  protected $facetSpecsType = GoogleCloudDiscoveryengineV1SearchRequestFacetSpec::class;
  protected $facetSpecsDataType = 'array';
  
  public $filter;
  protected $imageQueryType = GoogleCloudDiscoveryengineV1SearchRequestImageQuery::class;
  protected $imageQueryDataType = '';
  
  public $languageCode;
  protected $naturalLanguageQueryUnderstandingSpecType = GoogleCloudDiscoveryengineV1SearchRequestNaturalLanguageQueryUnderstandingSpec::class;
  protected $naturalLanguageQueryUnderstandingSpecDataType = '';
  
  public $offset;
  
  public $oneBoxPageSize;
  
  public $orderBy;
  
  public $pageCategories;
  
  public $pageSize;
  
  public $pageToken;
  
  public $params;
  
  public $query;
  protected $queryExpansionSpecType = GoogleCloudDiscoveryengineV1SearchRequestQueryExpansionSpec::class;
  protected $queryExpansionSpecDataType = '';
  
  public $rankingExpression;
  
  public $rankingExpressionBackend;
  protected $relevanceScoreSpecType = GoogleCloudDiscoveryengineV1SearchRequestRelevanceScoreSpec::class;
  protected $relevanceScoreSpecDataType = '';
  
  public $relevanceThreshold;
  
  public $safeSearch;
  protected $searchAsYouTypeSpecType = GoogleCloudDiscoveryengineV1SearchRequestSearchAsYouTypeSpec::class;
  protected $searchAsYouTypeSpecDataType = '';
  
  public $session;
  protected $sessionSpecType = GoogleCloudDiscoveryengineV1SearchRequestSessionSpec::class;
  protected $sessionSpecDataType = '';
  protected $spellCorrectionSpecType = GoogleCloudDiscoveryengineV1SearchRequestSpellCorrectionSpec::class;
  protected $spellCorrectionSpecDataType = '';
  protected $userInfoType = GoogleCloudDiscoveryengineV1UserInfo::class;
  protected $userInfoDataType = '';
  
  public $userLabels;
  
  public $userPseudoId;

  
  public function setBoostSpec(GoogleCloudDiscoveryengineV1SearchRequestBoostSpec $boostSpec)
  {
    $this->boostSpec = $boostSpec;
  }
  
  public function getBoostSpec()
  {
    return $this->boostSpec;
  }
  
  public function setBranch($branch)
  {
    $this->branch = $branch;
  }
  
  public function getBranch()
  {
    return $this->branch;
  }
  
  public function setCanonicalFilter($canonicalFilter)
  {
    $this->canonicalFilter = $canonicalFilter;
  }
  
  public function getCanonicalFilter()
  {
    return $this->canonicalFilter;
  }
  
  public function setContentSearchSpec(GoogleCloudDiscoveryengineV1SearchRequestContentSearchSpec $contentSearchSpec)
  {
    $this->contentSearchSpec = $contentSearchSpec;
  }
  
  public function getContentSearchSpec()
  {
    return $this->contentSearchSpec;
  }
  
  public function setCrowdingSpecs($crowdingSpecs)
  {
    $this->crowdingSpecs = $crowdingSpecs;
  }
  
  public function getCrowdingSpecs()
  {
    return $this->crowdingSpecs;
  }
  
  public function setDataStoreSpecs($dataStoreSpecs)
  {
    $this->dataStoreSpecs = $dataStoreSpecs;
  }
  
  public function getDataStoreSpecs()
  {
    return $this->dataStoreSpecs;
  }
  
  public function setDisplaySpec(GoogleCloudDiscoveryengineV1SearchRequestDisplaySpec $displaySpec)
  {
    $this->displaySpec = $displaySpec;
  }
  
  public function getDisplaySpec()
  {
    return $this->displaySpec;
  }
  
  public function setFacetSpecs($facetSpecs)
  {
    $this->facetSpecs = $facetSpecs;
  }
  
  public function getFacetSpecs()
  {
    return $this->facetSpecs;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setImageQuery(GoogleCloudDiscoveryengineV1SearchRequestImageQuery $imageQuery)
  {
    $this->imageQuery = $imageQuery;
  }
  
  public function getImageQuery()
  {
    return $this->imageQuery;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setNaturalLanguageQueryUnderstandingSpec(GoogleCloudDiscoveryengineV1SearchRequestNaturalLanguageQueryUnderstandingSpec $naturalLanguageQueryUnderstandingSpec)
  {
    $this->naturalLanguageQueryUnderstandingSpec = $naturalLanguageQueryUnderstandingSpec;
  }
  
  public function getNaturalLanguageQueryUnderstandingSpec()
  {
    return $this->naturalLanguageQueryUnderstandingSpec;
  }
  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
  
  public function setOneBoxPageSize($oneBoxPageSize)
  {
    $this->oneBoxPageSize = $oneBoxPageSize;
  }
  
  public function getOneBoxPageSize()
  {
    return $this->oneBoxPageSize;
  }
  
  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  
  public function setPageCategories($pageCategories)
  {
    $this->pageCategories = $pageCategories;
  }
  
  public function getPageCategories()
  {
    return $this->pageCategories;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setQueryExpansionSpec(GoogleCloudDiscoveryengineV1SearchRequestQueryExpansionSpec $queryExpansionSpec)
  {
    $this->queryExpansionSpec = $queryExpansionSpec;
  }
  
  public function getQueryExpansionSpec()
  {
    return $this->queryExpansionSpec;
  }
  
  public function setRankingExpression($rankingExpression)
  {
    $this->rankingExpression = $rankingExpression;
  }
  
  public function getRankingExpression()
  {
    return $this->rankingExpression;
  }
  
  public function setRankingExpressionBackend($rankingExpressionBackend)
  {
    $this->rankingExpressionBackend = $rankingExpressionBackend;
  }
  
  public function getRankingExpressionBackend()
  {
    return $this->rankingExpressionBackend;
  }
  
  public function setRelevanceScoreSpec(GoogleCloudDiscoveryengineV1SearchRequestRelevanceScoreSpec $relevanceScoreSpec)
  {
    $this->relevanceScoreSpec = $relevanceScoreSpec;
  }
  
  public function getRelevanceScoreSpec()
  {
    return $this->relevanceScoreSpec;
  }
  
  public function setRelevanceThreshold($relevanceThreshold)
  {
    $this->relevanceThreshold = $relevanceThreshold;
  }
  
  public function getRelevanceThreshold()
  {
    return $this->relevanceThreshold;
  }
  
  public function setSafeSearch($safeSearch)
  {
    $this->safeSearch = $safeSearch;
  }
  
  public function getSafeSearch()
  {
    return $this->safeSearch;
  }
  
  public function setSearchAsYouTypeSpec(GoogleCloudDiscoveryengineV1SearchRequestSearchAsYouTypeSpec $searchAsYouTypeSpec)
  {
    $this->searchAsYouTypeSpec = $searchAsYouTypeSpec;
  }
  
  public function getSearchAsYouTypeSpec()
  {
    return $this->searchAsYouTypeSpec;
  }
  
  public function setSession($session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
  
  public function setSessionSpec(GoogleCloudDiscoveryengineV1SearchRequestSessionSpec $sessionSpec)
  {
    $this->sessionSpec = $sessionSpec;
  }
  
  public function getSessionSpec()
  {
    return $this->sessionSpec;
  }
  
  public function setSpellCorrectionSpec(GoogleCloudDiscoveryengineV1SearchRequestSpellCorrectionSpec $spellCorrectionSpec)
  {
    $this->spellCorrectionSpec = $spellCorrectionSpec;
  }
  
  public function getSpellCorrectionSpec()
  {
    return $this->spellCorrectionSpec;
  }
  
  public function setUserInfo(GoogleCloudDiscoveryengineV1UserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
  
  public function setUserPseudoId($userPseudoId)
  {
    $this->userPseudoId = $userPseudoId;
  }
  
  public function getUserPseudoId()
  {
    return $this->userPseudoId;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchRequest');
