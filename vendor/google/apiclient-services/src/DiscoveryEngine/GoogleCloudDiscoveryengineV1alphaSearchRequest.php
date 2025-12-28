<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequest extends \Google\Collection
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
  protected $boostSpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestBoostSpec::class;
  protected $boostSpecDataType = '';
  
  public $branch;
  
  public $canonicalFilter;
  protected $contentSearchSpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestContentSearchSpec::class;
  protected $contentSearchSpecDataType = '';
  protected $crowdingSpecsType = GoogleCloudDiscoveryengineV1alphaSearchRequestCrowdingSpec::class;
  protected $crowdingSpecsDataType = 'array';
  protected $customFineTuningSpecType = GoogleCloudDiscoveryengineV1alphaCustomFineTuningSpec::class;
  protected $customFineTuningSpecDataType = '';
  protected $dataStoreSpecsType = GoogleCloudDiscoveryengineV1alphaSearchRequestDataStoreSpec::class;
  protected $dataStoreSpecsDataType = 'array';
  protected $displaySpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestDisplaySpec::class;
  protected $displaySpecDataType = '';
  protected $embeddingSpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestEmbeddingSpec::class;
  protected $embeddingSpecDataType = '';
  protected $facetSpecsType = GoogleCloudDiscoveryengineV1alphaSearchRequestFacetSpec::class;
  protected $facetSpecsDataType = 'array';
  
  public $filter;
  protected $imageQueryType = GoogleCloudDiscoveryengineV1alphaSearchRequestImageQuery::class;
  protected $imageQueryDataType = '';
  
  public $languageCode;
  protected $naturalLanguageQueryUnderstandingSpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestNaturalLanguageQueryUnderstandingSpec::class;
  protected $naturalLanguageQueryUnderstandingSpecDataType = '';
  
  public $offset;
  
  public $oneBoxPageSize;
  
  public $orderBy;
  
  public $pageCategories;
  
  public $pageSize;
  
  public $pageToken;
  
  public $params;
  protected $personalizationSpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestPersonalizationSpec::class;
  protected $personalizationSpecDataType = '';
  
  public $query;
  protected $queryExpansionSpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestQueryExpansionSpec::class;
  protected $queryExpansionSpecDataType = '';
  
  public $rankingExpression;
  
  public $rankingExpressionBackend;
  
  public $regionCode;
  protected $relevanceScoreSpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestRelevanceScoreSpec::class;
  protected $relevanceScoreSpecDataType = '';
  
  public $relevanceThreshold;
  
  public $safeSearch;
  protected $searchAddonSpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestSearchAddonSpec::class;
  protected $searchAddonSpecDataType = '';
  protected $searchAsYouTypeSpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestSearchAsYouTypeSpec::class;
  protected $searchAsYouTypeSpecDataType = '';
  
  public $servingConfig;
  
  public $session;
  protected $sessionSpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestSessionSpec::class;
  protected $sessionSpecDataType = '';
  protected $spellCorrectionSpecType = GoogleCloudDiscoveryengineV1alphaSearchRequestSpellCorrectionSpec::class;
  protected $spellCorrectionSpecDataType = '';
  
  public $useLatestData;
  protected $userInfoType = GoogleCloudDiscoveryengineV1alphaUserInfo::class;
  protected $userInfoDataType = '';
  
  public $userLabels;
  
  public $userPseudoId;

  
  public function setBoostSpec(GoogleCloudDiscoveryengineV1alphaSearchRequestBoostSpec $boostSpec)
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
  
  public function setContentSearchSpec(GoogleCloudDiscoveryengineV1alphaSearchRequestContentSearchSpec $contentSearchSpec)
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
  
  public function setCustomFineTuningSpec(GoogleCloudDiscoveryengineV1alphaCustomFineTuningSpec $customFineTuningSpec)
  {
    $this->customFineTuningSpec = $customFineTuningSpec;
  }
  
  public function getCustomFineTuningSpec()
  {
    return $this->customFineTuningSpec;
  }
  
  public function setDataStoreSpecs($dataStoreSpecs)
  {
    $this->dataStoreSpecs = $dataStoreSpecs;
  }
  
  public function getDataStoreSpecs()
  {
    return $this->dataStoreSpecs;
  }
  
  public function setDisplaySpec(GoogleCloudDiscoveryengineV1alphaSearchRequestDisplaySpec $displaySpec)
  {
    $this->displaySpec = $displaySpec;
  }
  
  public function getDisplaySpec()
  {
    return $this->displaySpec;
  }
  
  public function setEmbeddingSpec(GoogleCloudDiscoveryengineV1alphaSearchRequestEmbeddingSpec $embeddingSpec)
  {
    $this->embeddingSpec = $embeddingSpec;
  }
  
  public function getEmbeddingSpec()
  {
    return $this->embeddingSpec;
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
  
  public function setImageQuery(GoogleCloudDiscoveryengineV1alphaSearchRequestImageQuery $imageQuery)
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
  
  public function setNaturalLanguageQueryUnderstandingSpec(GoogleCloudDiscoveryengineV1alphaSearchRequestNaturalLanguageQueryUnderstandingSpec $naturalLanguageQueryUnderstandingSpec)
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
  
  public function setPersonalizationSpec(GoogleCloudDiscoveryengineV1alphaSearchRequestPersonalizationSpec $personalizationSpec)
  {
    $this->personalizationSpec = $personalizationSpec;
  }
  
  public function getPersonalizationSpec()
  {
    return $this->personalizationSpec;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setQueryExpansionSpec(GoogleCloudDiscoveryengineV1alphaSearchRequestQueryExpansionSpec $queryExpansionSpec)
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
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setRelevanceScoreSpec(GoogleCloudDiscoveryengineV1alphaSearchRequestRelevanceScoreSpec $relevanceScoreSpec)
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
  
  public function setSearchAddonSpec(GoogleCloudDiscoveryengineV1alphaSearchRequestSearchAddonSpec $searchAddonSpec)
  {
    $this->searchAddonSpec = $searchAddonSpec;
  }
  
  public function getSearchAddonSpec()
  {
    return $this->searchAddonSpec;
  }
  
  public function setSearchAsYouTypeSpec(GoogleCloudDiscoveryengineV1alphaSearchRequestSearchAsYouTypeSpec $searchAsYouTypeSpec)
  {
    $this->searchAsYouTypeSpec = $searchAsYouTypeSpec;
  }
  
  public function getSearchAsYouTypeSpec()
  {
    return $this->searchAsYouTypeSpec;
  }
  
  public function setServingConfig($servingConfig)
  {
    $this->servingConfig = $servingConfig;
  }
  
  public function getServingConfig()
  {
    return $this->servingConfig;
  }
  
  public function setSession($session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
  
  public function setSessionSpec(GoogleCloudDiscoveryengineV1alphaSearchRequestSessionSpec $sessionSpec)
  {
    $this->sessionSpec = $sessionSpec;
  }
  
  public function getSessionSpec()
  {
    return $this->sessionSpec;
  }
  
  public function setSpellCorrectionSpec(GoogleCloudDiscoveryengineV1alphaSearchRequestSpellCorrectionSpec $spellCorrectionSpec)
  {
    $this->spellCorrectionSpec = $spellCorrectionSpec;
  }
  
  public function getSpellCorrectionSpec()
  {
    return $this->spellCorrectionSpec;
  }
  
  public function setUseLatestData($useLatestData)
  {
    $this->useLatestData = $useLatestData;
  }
  
  public function getUseLatestData()
  {
    return $this->useLatestData;
  }
  
  public function setUserInfo(GoogleCloudDiscoveryengineV1alphaUserInfo $userInfo)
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


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequest');
