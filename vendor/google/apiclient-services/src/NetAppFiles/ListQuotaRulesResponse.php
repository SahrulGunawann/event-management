<?php


namespace Google\Service\NetAppFiles;

class ListQuotaRulesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $quotaRulesType = QuotaRule::class;
  protected $quotaRulesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQuotaRules($quotaRules)
  {
    $this->quotaRules = $quotaRules;
  }
  
  public function getQuotaRules()
  {
    return $this->quotaRules;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListQuotaRulesResponse::class, 'Google_Service_NetAppFiles_ListQuotaRulesResponse');
