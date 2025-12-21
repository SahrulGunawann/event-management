<?php


namespace Google\Service\SecretManager;

class ListSecretsResponse extends \Google\Collection
{
  protected $collection_key = 'secrets';
  
  public $nextPageToken;
  protected $secretsType = Secret::class;
  protected $secretsDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecrets($secrets)
  {
    $this->secrets = $secrets;
  }
  
  public function getSecrets()
  {
    return $this->secrets;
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


class_alias(ListSecretsResponse::class, 'Google_Service_SecretManager_ListSecretsResponse');
