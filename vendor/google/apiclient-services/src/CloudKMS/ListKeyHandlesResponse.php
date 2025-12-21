<?php


namespace Google\Service\CloudKMS;

class ListKeyHandlesResponse extends \Google\Collection
{
  protected $collection_key = 'keyHandles';
  protected $keyHandlesType = KeyHandle::class;
  protected $keyHandlesDataType = 'array';
  
  public $nextPageToken;

  
  public function setKeyHandles($keyHandles)
  {
    $this->keyHandles = $keyHandles;
  }
  
  public function getKeyHandles()
  {
    return $this->keyHandles;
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


class_alias(ListKeyHandlesResponse::class, 'Google_Service_CloudKMS_ListKeyHandlesResponse');
