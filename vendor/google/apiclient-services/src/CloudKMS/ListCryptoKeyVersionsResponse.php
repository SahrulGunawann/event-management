<?php


namespace Google\Service\CloudKMS;

class ListCryptoKeyVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'cryptoKeyVersions';
  protected $cryptoKeyVersionsType = CryptoKeyVersion::class;
  protected $cryptoKeyVersionsDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setCryptoKeyVersions($cryptoKeyVersions)
  {
    $this->cryptoKeyVersions = $cryptoKeyVersions;
  }
  
  public function getCryptoKeyVersions()
  {
    return $this->cryptoKeyVersions;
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


class_alias(ListCryptoKeyVersionsResponse::class, 'Google_Service_CloudKMS_ListCryptoKeyVersionsResponse');
