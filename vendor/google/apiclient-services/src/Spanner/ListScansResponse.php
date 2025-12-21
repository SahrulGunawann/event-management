<?php


namespace Google\Service\Spanner;

class ListScansResponse extends \Google\Collection
{
  protected $collection_key = 'scans';
  
  public $nextPageToken;
  protected $scansType = Scan::class;
  protected $scansDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setScans($scans)
  {
    $this->scans = $scans;
  }
  
  public function getScans()
  {
    return $this->scans;
  }
}


class_alias(ListScansResponse::class, 'Google_Service_Spanner_ListScansResponse');
