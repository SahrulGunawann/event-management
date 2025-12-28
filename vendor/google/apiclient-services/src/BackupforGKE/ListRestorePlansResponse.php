<?php


namespace Google\Service\BackupforGKE;

class ListRestorePlansResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $restorePlansType = RestorePlan::class;
  protected $restorePlansDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRestorePlans($restorePlans)
  {
    $this->restorePlans = $restorePlans;
  }
  
  public function getRestorePlans()
  {
    return $this->restorePlans;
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


class_alias(ListRestorePlansResponse::class, 'Google_Service_BackupforGKE_ListRestorePlansResponse');
