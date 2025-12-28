<?php


namespace Google\Service\CertificateManager;

class ListCertificateMapEntriesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $certificateMapEntriesType = CertificateMapEntry::class;
  protected $certificateMapEntriesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCertificateMapEntries($certificateMapEntries)
  {
    $this->certificateMapEntries = $certificateMapEntries;
  }
  
  public function getCertificateMapEntries()
  {
    return $this->certificateMapEntries;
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


class_alias(ListCertificateMapEntriesResponse::class, 'Google_Service_CertificateManager_ListCertificateMapEntriesResponse');
