<?php


namespace Google\Service\SearchConsole;

class IndexStatusInspectionResult extends \Google\Collection
{
  
  public const CRAWLED_AS_CRAWLING_USER_AGENT_UNSPECIFIED = 'CRAWLING_USER_AGENT_UNSPECIFIED';
  
  public const CRAWLED_AS_DESKTOP = 'DESKTOP';
  
  public const CRAWLED_AS_MOBILE = 'MOBILE';
  
  public const INDEXING_STATE_INDEXING_STATE_UNSPECIFIED = 'INDEXING_STATE_UNSPECIFIED';
  
  public const INDEXING_STATE_INDEXING_ALLOWED = 'INDEXING_ALLOWED';
  
  public const INDEXING_STATE_BLOCKED_BY_META_TAG = 'BLOCKED_BY_META_TAG';
  
  public const INDEXING_STATE_BLOCKED_BY_HTTP_HEADER = 'BLOCKED_BY_HTTP_HEADER';
  
  public const INDEXING_STATE_BLOCKED_BY_ROBOTS_TXT = 'BLOCKED_BY_ROBOTS_TXT';
  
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
  protected $collection_key = 'sitemap';
  
  public $coverageState;
  
  public $crawledAs;
  
  public $googleCanonical;
  
  public $indexingState;
  
  public $lastCrawlTime;
  
  public $pageFetchState;
  
  public $referringUrls;
  
  public $robotsTxtState;
  
  public $sitemap;
  
  public $userCanonical;
  
  public $verdict;

  
  public function setCoverageState($coverageState)
  {
    $this->coverageState = $coverageState;
  }
  
  public function getCoverageState()
  {
    return $this->coverageState;
  }
  
  public function setCrawledAs($crawledAs)
  {
    $this->crawledAs = $crawledAs;
  }
  
  public function getCrawledAs()
  {
    return $this->crawledAs;
  }
  
  public function setGoogleCanonical($googleCanonical)
  {
    $this->googleCanonical = $googleCanonical;
  }
  
  public function getGoogleCanonical()
  {
    return $this->googleCanonical;
  }
  
  public function setIndexingState($indexingState)
  {
    $this->indexingState = $indexingState;
  }
  
  public function getIndexingState()
  {
    return $this->indexingState;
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
  
  public function setReferringUrls($referringUrls)
  {
    $this->referringUrls = $referringUrls;
  }
  
  public function getReferringUrls()
  {
    return $this->referringUrls;
  }
  
  public function setRobotsTxtState($robotsTxtState)
  {
    $this->robotsTxtState = $robotsTxtState;
  }
  
  public function getRobotsTxtState()
  {
    return $this->robotsTxtState;
  }
  
  public function setSitemap($sitemap)
  {
    $this->sitemap = $sitemap;
  }
  
  public function getSitemap()
  {
    return $this->sitemap;
  }
  
  public function setUserCanonical($userCanonical)
  {
    $this->userCanonical = $userCanonical;
  }
  
  public function getUserCanonical()
  {
    return $this->userCanonical;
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


class_alias(IndexStatusInspectionResult::class, 'Google_Service_SearchConsole_IndexStatusInspectionResult');
