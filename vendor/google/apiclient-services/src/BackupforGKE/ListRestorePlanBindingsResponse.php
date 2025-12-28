<?php


namespace Google\Service\BackupforGKE;

class ListRestorePlanBindingsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $restorePlanBindingsType = RestorePlanBinding::class;
  protected $restorePlanBindingsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRestorePlanBindings($restorePlanBindings)
  {
    $this->restorePlanBindings = $restorePlanBindings;
  }
  
  public function getRestorePlanBindings()
  {
    return $this->restorePlanBindings;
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


class_alias(ListRestorePlanBindingsResponse::class, 'Google_Service_BackupforGKE_ListRestorePlanBindingsResponse');
