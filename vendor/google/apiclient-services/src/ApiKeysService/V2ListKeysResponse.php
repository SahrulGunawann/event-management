<?php


namespace Google\Service\ApiKeysService;

class V2ListKeysResponse extends \Google\Collection
{
  protected $collection_key = 'keys';
  protected $keysType = V2Key::class;
  protected $keysDataType = 'array';
  
  public $nextPageToken;

  
  public function setKeys($keys)
  {
    $this->keys = $keys;
  }
  
  public function getKeys()
  {
    return $this->keys;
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


class_alias(V2ListKeysResponse::class, 'Google_Service_ApiKeysService_V2ListKeysResponse');
