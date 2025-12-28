<?php


namespace Google\Service\CertificateAuthorityService;

class ListCaPoolsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $caPoolsType = CaPool::class;
  protected $caPoolsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCaPools($caPools)
  {
    $this->caPools = $caPools;
  }
  
  public function getCaPools()
  {
    return $this->caPools;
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


class_alias(ListCaPoolsResponse::class, 'Google_Service_CertificateAuthorityService_ListCaPoolsResponse');
