<?php


namespace Google\Service\Adsense;

class ListPolicyIssuesResponse extends \Google\Collection
{
  protected $collection_key = 'policyIssues';
  
  public $nextPageToken;
  protected $policyIssuesType = PolicyIssue::class;
  protected $policyIssuesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPolicyIssues($policyIssues)
  {
    $this->policyIssues = $policyIssues;
  }
  
  public function getPolicyIssues()
  {
    return $this->policyIssues;
  }
}


class_alias(ListPolicyIssuesResponse::class, 'Google_Service_Adsense_ListPolicyIssuesResponse');
