<?php


namespace Google\Service\CertificateManager;

class ListTrustConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $trustConfigsType = TrustConfig::class;
  protected $trustConfigsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTrustConfigs($trustConfigs)
  {
    $this->trustConfigs = $trustConfigs;
  }
  
  public function getTrustConfigs()
  {
    return $this->trustConfigs;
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


class_alias(ListTrustConfigsResponse::class, 'Google_Service_CertificateManager_ListTrustConfigsResponse');
