<?php


namespace Google\Service\Acceleratedmobilepageurl;

class BatchGetAmpUrlsRequest extends \Google\Collection
{
  
  public const LOOKUP_STRATEGY_FETCH_LIVE_DOC = 'FETCH_LIVE_DOC';
  
  public const LOOKUP_STRATEGY_IN_INDEX_DOC = 'IN_INDEX_DOC';
  protected $collection_key = 'urls';
  
  public $lookupStrategy;
  
  public $urls;

  
  public function setLookupStrategy($lookupStrategy)
  {
    $this->lookupStrategy = $lookupStrategy;
  }
  
  public function getLookupStrategy()
  {
    return $this->lookupStrategy;
  }
  
  public function setUrls($urls)
  {
    $this->urls = $urls;
  }
  
  public function getUrls()
  {
    return $this->urls;
  }
}


class_alias(BatchGetAmpUrlsRequest::class, 'Google_Service_Acceleratedmobilepageurl_BatchGetAmpUrlsRequest');
