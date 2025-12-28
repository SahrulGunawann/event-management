<?php


namespace Google\Service\CertificateAuthorityService;

class ListCertificatesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $certificatesType = Certificate::class;
  protected $certificatesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCertificates($certificates)
  {
    $this->certificates = $certificates;
  }
  
  public function getCertificates()
  {
    return $this->certificates;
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


class_alias(ListCertificatesResponse::class, 'Google_Service_CertificateAuthorityService_ListCertificatesResponse');
