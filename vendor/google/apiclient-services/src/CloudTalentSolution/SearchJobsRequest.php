<?php


namespace Google\Service\CloudTalentSolution;

class SearchJobsRequest extends \Google\Collection
{
  
  public const DIVERSIFICATION_LEVEL_DIVERSIFICATION_LEVEL_UNSPECIFIED = 'DIVERSIFICATION_LEVEL_UNSPECIFIED';
  
  public const DIVERSIFICATION_LEVEL_DISABLED = 'DISABLED';
  
  public const DIVERSIFICATION_LEVEL_SIMPLE = 'SIMPLE';
  
  public const DIVERSIFICATION_LEVEL_ONE_PER_COMPANY = 'ONE_PER_COMPANY';
  
  public const DIVERSIFICATION_LEVEL_TWO_PER_COMPANY = 'TWO_PER_COMPANY';
  
  public const DIVERSIFICATION_LEVEL_MAX_THREE_PER_COMPANY = 'MAX_THREE_PER_COMPANY';
  
  public const DIVERSIFICATION_LEVEL_DIVERSIFY_BY_LOOSER_SIMILARITY = 'DIVERSIFY_BY_LOOSER_SIMILARITY';
  
  public const JOB_VIEW_JOB_VIEW_UNSPECIFIED = 'JOB_VIEW_UNSPECIFIED';
  
  public const JOB_VIEW_JOB_VIEW_ID_ONLY = 'JOB_VIEW_ID_ONLY';
  
  public const JOB_VIEW_JOB_VIEW_MINIMAL = 'JOB_VIEW_MINIMAL';
  
  public const JOB_VIEW_JOB_VIEW_SMALL = 'JOB_VIEW_SMALL';
  
  public const JOB_VIEW_JOB_VIEW_FULL = 'JOB_VIEW_FULL';
  
  public const KEYWORD_MATCH_MODE_KEYWORD_MATCH_MODE_UNSPECIFIED = 'KEYWORD_MATCH_MODE_UNSPECIFIED';
  
  public const KEYWORD_MATCH_MODE_KEYWORD_MATCH_DISABLED = 'KEYWORD_MATCH_DISABLED';
  
  public const KEYWORD_MATCH_MODE_KEYWORD_MATCH_ALL = 'KEYWORD_MATCH_ALL';
  
  public const KEYWORD_MATCH_MODE_KEYWORD_MATCH_TITLE_ONLY = 'KEYWORD_MATCH_TITLE_ONLY';
  
  public const RELEVANCE_THRESHOLD_RELEVANCE_THRESHOLD_UNSPECIFIED = 'RELEVANCE_THRESHOLD_UNSPECIFIED';
  
  public const RELEVANCE_THRESHOLD_LOWEST = 'LOWEST';
  
  public const RELEVANCE_THRESHOLD_LOW = 'LOW';
  
  public const RELEVANCE_THRESHOLD_MEDIUM = 'MEDIUM';
  
  public const RELEVANCE_THRESHOLD_HIGH = 'HIGH';
  
  public const SEARCH_MODE_SEARCH_MODE_UNSPECIFIED = 'SEARCH_MODE_UNSPECIFIED';
  
  public const SEARCH_MODE_JOB_SEARCH = 'JOB_SEARCH';
  
  public const SEARCH_MODE_FEATURED_JOB_SEARCH = 'FEATURED_JOB_SEARCH';
  protected $collection_key = 'histogramQueries';
  protected $customRankingInfoType = CustomRankingInfo::class;
  protected $customRankingInfoDataType = '';
  
  public $disableKeywordMatch;
  
  public $diversificationLevel;
  
  public $enableBroadening;
  protected $histogramQueriesType = HistogramQuery::class;
  protected $histogramQueriesDataType = 'array';
  protected $jobQueryType = JobQuery::class;
  protected $jobQueryDataType = '';
  
  public $jobView;
  
  public $keywordMatchMode;
  
  public $maxPageSize;
  
  public $offset;
  
  public $orderBy;
  
  public $pageToken;
  
  public $relevanceThreshold;
  protected $requestMetadataType = RequestMetadata::class;
  protected $requestMetadataDataType = '';
  
  public $searchMode;

  
  public function setCustomRankingInfo(CustomRankingInfo $customRankingInfo)
  {
    $this->customRankingInfo = $customRankingInfo;
  }
  
  public function getCustomRankingInfo()
  {
    return $this->customRankingInfo;
  }
  
  public function setDisableKeywordMatch($disableKeywordMatch)
  {
    $this->disableKeywordMatch = $disableKeywordMatch;
  }
  
  public function getDisableKeywordMatch()
  {
    return $this->disableKeywordMatch;
  }
  
  public function setDiversificationLevel($diversificationLevel)
  {
    $this->diversificationLevel = $diversificationLevel;
  }
  
  public function getDiversificationLevel()
  {
    return $this->diversificationLevel;
  }
  
  public function setEnableBroadening($enableBroadening)
  {
    $this->enableBroadening = $enableBroadening;
  }
  
  public function getEnableBroadening()
  {
    return $this->enableBroadening;
  }
  
  public function setHistogramQueries($histogramQueries)
  {
    $this->histogramQueries = $histogramQueries;
  }
  
  public function getHistogramQueries()
  {
    return $this->histogramQueries;
  }
  
  public function setJobQuery(JobQuery $jobQuery)
  {
    $this->jobQuery = $jobQuery;
  }
  
  public function getJobQuery()
  {
    return $this->jobQuery;
  }
  
  public function setJobView($jobView)
  {
    $this->jobView = $jobView;
  }
  
  public function getJobView()
  {
    return $this->jobView;
  }
  
  public function setKeywordMatchMode($keywordMatchMode)
  {
    $this->keywordMatchMode = $keywordMatchMode;
  }
  
  public function getKeywordMatchMode()
  {
    return $this->keywordMatchMode;
  }
  
  public function setMaxPageSize($maxPageSize)
  {
    $this->maxPageSize = $maxPageSize;
  }
  
  public function getMaxPageSize()
  {
    return $this->maxPageSize;
  }
  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
  
  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setRelevanceThreshold($relevanceThreshold)
  {
    $this->relevanceThreshold = $relevanceThreshold;
  }
  
  public function getRelevanceThreshold()
  {
    return $this->relevanceThreshold;
  }
  
  public function setRequestMetadata(RequestMetadata $requestMetadata)
  {
    $this->requestMetadata = $requestMetadata;
  }
  
  public function getRequestMetadata()
  {
    return $this->requestMetadata;
  }
  
  public function setSearchMode($searchMode)
  {
    $this->searchMode = $searchMode;
  }
  
  public function getSearchMode()
  {
    return $this->searchMode;
  }
}


class_alias(SearchJobsRequest::class, 'Google_Service_CloudTalentSolution_SearchJobsRequest');
