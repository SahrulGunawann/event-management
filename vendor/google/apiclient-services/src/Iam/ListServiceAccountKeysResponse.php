<?php


namespace Google\Service\Iam;

class ListServiceAccountKeysResponse extends \Google\Collection
{
  protected $collection_key = 'keys';
  protected $keysType = ServiceAccountKey::class;
  protected $keysDataType = 'array';
  public $keys;

  
  public function setKeys($keys)
  {
    $this->keys = $keys;
  }
  
  public function getKeys()
  {
    return $this->keys;
  }
}


class_alias(ListServiceAccountKeysResponse::class, 'Google_Service_Iam_ListServiceAccountKeysResponse');
