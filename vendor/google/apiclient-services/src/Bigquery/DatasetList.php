<?php


namespace Google\Service\Bigquery;

class DatasetList extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $datasetsType = DatasetListDatasets::class;
  protected $datasetsDataType = 'array';
  
  public $etag;
  
  public $kind;
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDatasets($datasets)
  {
    $this->datasets = $datasets;
  }
  
  public function getDatasets()
  {
    return $this->datasets;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(DatasetList::class, 'Google_Service_Bigquery_DatasetList');
