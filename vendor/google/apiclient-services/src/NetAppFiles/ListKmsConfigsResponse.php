<?php


namespace Google\Service\NetAppFiles;

class ListKmsConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $kmsConfigsType = KmsConfig::class;
  protected $kmsConfigsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setKmsConfigs($kmsConfigs)
  {
    $this->kmsConfigs = $kmsConfigs;
  }
  
  public function getKmsConfigs()
  {
    return $this->kmsConfigs;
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


class_alias(ListKmsConfigsResponse::class, 'Google_Service_NetAppFiles_ListKmsConfigsResponse');
