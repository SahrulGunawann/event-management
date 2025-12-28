<?php


namespace Google\Service\Monitoring;

class ListAlertPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'alertPolicies';
  protected $alertPoliciesType = AlertPolicy::class;
  protected $alertPoliciesDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setAlertPolicies($alertPolicies)
  {
    $this->alertPolicies = $alertPolicies;
  }
  
  public function getAlertPolicies()
  {
    return $this->alertPolicies;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListAlertPoliciesResponse::class, 'Google_Service_Monitoring_ListAlertPoliciesResponse');
