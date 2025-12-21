<?php


namespace Google\Service\CertificateAuthorityService;

class ListCertificateRevocationListsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $certificateRevocationListsType = CertificateRevocationList::class;
  protected $certificateRevocationListsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCertificateRevocationLists($certificateRevocationLists)
  {
    $this->certificateRevocationLists = $certificateRevocationLists;
  }
  
  public function getCertificateRevocationLists()
  {
    return $this->certificateRevocationLists;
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


class_alias(ListCertificateRevocationListsResponse::class, 'Google_Service_CertificateAuthorityService_ListCertificateRevocationListsResponse');
