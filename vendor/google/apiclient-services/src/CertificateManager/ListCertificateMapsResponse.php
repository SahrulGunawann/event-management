<?php


namespace Google\Service\CertificateManager;

class ListCertificateMapsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $certificateMapsType = CertificateMap::class;
  protected $certificateMapsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCertificateMaps($certificateMaps)
  {
    $this->certificateMaps = $certificateMaps;
  }
  
  public function getCertificateMaps()
  {
    return $this->certificateMaps;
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


class_alias(ListCertificateMapsResponse::class, 'Google_Service_CertificateManager_ListCertificateMapsResponse');
