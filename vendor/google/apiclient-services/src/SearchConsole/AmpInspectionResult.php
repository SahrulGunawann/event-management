<?php


namespace Google\Service\SearchConsole;

class AmpInspectionResult extends \Google\Collection
{
  
  public const AMP_INDEX_STATUS_VERDICT_VERDICT_UNSPECIFIED = 'VERDICT_UNSPECIFIED';
  
  public const AMP_INDEX_STATUS_VERDICT_PASS = 'PASS';
  
  public const AMP_INDEX_STATUS_VERDICT_PARTIAL = 'PARTIAL';
  
  public const AMP_INDEX_STATUS_VERDICT_FAIL = 'FAIL';
  
  public const AMP_INDEX_STATUS_VERDICT_NEUTRAL = 'NEUTRAL';
  
  public const INDEXING_STATE_AMP_INDEXING_STATE_UNSPECIFIED = 'AMP_INDEXING_STATE_UNSPECIFIED';
  
  public const INDEXING_STATE_AMP_INDEXING_ALLOWED = 'AMP_INDEXING_ALLOWED';
  
  public const INDEXING_STATE_BLOCKED_DUE_TO_NOINDEX = 'BLOCKED_DUE_TO_NOINDEX';
  
  public const INDEXING_STATE_BLOCKED_DUE_TO_EXPIRED_UNAVAILABLE_AFTER = 'BLOCKED_DUE_TO_EXPIRED_UNAVAILABLE_AFTER';
  
  public const PAGE_FETCH_STATE_PAGE_FETCH_STATE_UNSPECIFIED = 'PAGE_FETCH_STATE_UNSPECIFIED';
  
  public const PAGE_FETCH_STATE_SUCCESSFUL = 'SUCCESSFUL';
  
  public const PAGE_FETCH_STATE_SOFT_404 = 'SOFT_404';
  
  public const PAGE_FETCH_STATE_BLOCKED_ROBOTS_TXT = 'BLOCKED_ROBOTS_TXT';
  
  public const PAGE_FETCH_STATE_NOT_FOUND = 'NOT_FOUND';
  
  public const PAGE_FETCH_STATE_ACCESS_DENIED = 'ACCESS_DENIED';
  
  public const PAGE_FETCH_STATE_SERVER_ERROR = 'SERVER_ERROR';
  
  public const PAGE_FETCH_STATE_REDIRECT_ERROR = 'REDIRECT_ERROR';
  
  public const PAGE_FETCH_STATE_ACCESS_FORBIDDEN = 'ACCESS_FORBIDDEN';
  
  public const PAGE_FETCH_STATE_BLOCKED_4XX = 'BLOCKED_4XX';
  
  public const PAGE_FETCH_STATE_INTERNAL_CRAWL_ERROR = 'INTERNAL_CRAWL_ERROR';
  
  public const PAGE_FETCH_STATE_INVALID_URL = 'INVALID_URL';
  
  public const ROBOTS_TXT_STATE_ROBOTS_TXT_STATE_UNSPECIFIED = 'ROBOTS_TXT_STATE_UNSPECIFIED';
  
  public const ROBOTS_TXT_STATE_ALLOWED = 'ALLOWED';
  
  public const ROBOTS_TXT_STATE_DISALLOWED = 'DISALLOWED';
  
  public const VERDICT_VERDICT_UNSPECIFIED = 'VERDICT_UNSPECIFIED';
  
  public const VERDICT_PASS = 'PASS';
  
  public const VERDICT_PARTIAL = 'PARTIAL';
  
  public const VERDICT_FAIL = 'FAIL';
  
  public const VERDICT_NEUTRAL = 'NEUTRAL';
  protected $collection_key = 'issues';
  
  public $ampIndexStatusVerdict;
  
  public $ampUrl;
  
  public $indexingState;
  protected $issuesType = AmpIssue::class;
  protected $issuesDataType = 'array';
  
  public $lastCrawlTime;
  
  public $pageFetchState;
  
  public $robotsTxtState;
  
  public $verdict;

  
  public function setAmpIndexStatusVerdict($ampIndexStatusVerdict)
  {
    $this->ampIndexStatusVerdict = $ampIndexStatusVerdict;
  }
  
  public function getAmpIndexStatusVerdict()
  {
    return $this->ampIndexStatusVerdict;
  }
  
  public function setAmpUrl($ampUrl)
  {
    $this->ampUrl = $ampUrl;
  }
  
  public function getAmpUrl()
  {
    return $this->ampUrl;
  }
  
  public function setIndexingState($indexingState)
  {
    $this->indexingState = $indexingState;
  }
  
  public function getIndexingState()
  {
    return $this->indexingState;
  }
  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
  
  public function setLastCrawlTime($lastCrawlTime)
  {
    $this->lastCrawlTime = $lastCrawlTime;
  }
  
  public function getLastCrawlTime()
  {
    return $this->lastCrawlTime;
  }
  
  public function setPageFetchState($pageFetchState)
  {
    $this->pageFetchState = $pageFetchState;
  }
  
  public function getPageFetchState()
  {
    return $this->pageFetchState;
  }
  
  public function setRobotsTxtState($robotsTxtState)
  {
    $this->robotsTxtState = $robotsTxtState;
  }
  
  public function getRobotsTxtState()
  {
    return $this->robotsTxtState;
  }
  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(AmpInspectionResult::class, 'Google_Service_SearchConsole_AmpInspectionResult');
