<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListDataScansResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $dataScansType = GoogleCloudDataplexV1DataScan::class;
  protected $dataScansDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDataScans($dataScans)
  {
    $this->dataScans = $dataScans;
  }
  
  public function getDataScans()
  {
    return $this->dataScans;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(GoogleCloudDataplexV1ListDataScansResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListDataScansResponse');
