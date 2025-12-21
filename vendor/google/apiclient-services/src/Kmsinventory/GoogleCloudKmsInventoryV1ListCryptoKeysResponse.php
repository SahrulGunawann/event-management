<?php


namespace Google\Service\Kmsinventory;

class GoogleCloudKmsInventoryV1ListCryptoKeysResponse extends \Google\Collection
{
  protected $collection_key = 'cryptoKeys';
  protected $cryptoKeysType = GoogleCloudKmsV1CryptoKey::class;
  protected $cryptoKeysDataType = 'array';
  
  public $nextPageToken;

  
  public function setCryptoKeys($cryptoKeys)
  {
    $this->cryptoKeys = $cryptoKeys;
  }
  
  public function getCryptoKeys()
  {
    return $this->cryptoKeys;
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


class_alias(GoogleCloudKmsInventoryV1ListCryptoKeysResponse::class, 'Google_Service_Kmsinventory_GoogleCloudKmsInventoryV1ListCryptoKeysResponse');
