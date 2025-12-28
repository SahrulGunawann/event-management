<?php


namespace Google\Service\DataTransfer;

class DataTransfersListResponse extends \Google\Collection
{
  protected $collection_key = 'dataTransfers';
  protected $dataTransfersType = DataTransfer::class;
  protected $dataTransfersDataType = 'array';
  
  public $etag;
  
  public $kind;
  
  public $nextPageToken;

  
  public function setDataTransfers($dataTransfers)
  {
    $this->dataTransfers = $dataTransfers;
  }
  
  public function getDataTransfers()
  {
    return $this->dataTransfers;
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
}


class_alias(DataTransfersListResponse::class, 'Google_Service_DataTransfer_DataTransfersListResponse');
