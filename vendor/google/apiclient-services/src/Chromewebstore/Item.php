<?php


namespace Google\Service\Chromewebstore;

class Item extends \Google\Collection
{
  protected $collection_key = 'itemError';
  
  public $crxVersion;
  
  public $id;
  protected $itemErrorType = ItemError::class;
  protected $itemErrorDataType = 'array';
  
  public $kind;
  
  public $publicKey;
  
  public $uploadState;

  
  public function setCrxVersion($crxVersion)
  {
    $this->crxVersion = $crxVersion;
  }
  
  public function getCrxVersion()
  {
    return $this->crxVersion;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setItemError($itemError)
  {
    $this->itemError = $itemError;
  }
  
  public function getItemError()
  {
    return $this->itemError;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPublicKey($publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
  
  public function setUploadState($uploadState)
  {
    $this->uploadState = $uploadState;
  }
  
  public function getUploadState()
  {
    return $this->uploadState;
  }
}


class_alias(Item::class, 'Google_Service_Chromewebstore_Item');
