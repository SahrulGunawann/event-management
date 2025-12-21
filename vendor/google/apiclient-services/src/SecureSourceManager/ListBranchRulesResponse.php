<?php


namespace Google\Service\SecureSourceManager;

class ListBranchRulesResponse extends \Google\Collection
{
  protected $collection_key = 'branchRules';
  protected $branchRulesType = BranchRule::class;
  protected $branchRulesDataType = 'array';
  
  public $nextPageToken;

  
  public function setBranchRules($branchRules)
  {
    $this->branchRules = $branchRules;
  }
  
  public function getBranchRules()
  {
    return $this->branchRules;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListBranchRulesResponse::class, 'Google_Service_SecureSourceManager_ListBranchRulesResponse');
