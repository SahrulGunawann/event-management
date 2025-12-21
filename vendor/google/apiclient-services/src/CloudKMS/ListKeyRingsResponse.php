<?php


namespace Google\Service\CloudKMS;

class ListKeyRingsResponse extends \Google\Collection
{
  protected $collection_key = 'keyRings';
  protected $keyRingsType = KeyRing::class;
  protected $keyRingsDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setKeyRings($keyRings)
  {
    $this->keyRings = $keyRings;
  }
  
  public function getKeyRings()
  {
    return $this->keyRings;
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


class_alias(ListKeyRingsResponse::class, 'Google_Service_CloudKMS_ListKeyRingsResponse');
