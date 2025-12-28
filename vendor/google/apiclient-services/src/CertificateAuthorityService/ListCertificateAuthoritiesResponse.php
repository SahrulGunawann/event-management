<?php


namespace Google\Service\CertificateAuthorityService;

class ListCertificateAuthoritiesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $certificateAuthoritiesType = CertificateAuthority::class;
  protected $certificateAuthoritiesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCertificateAuthorities($certificateAuthorities)
  {
    $this->certificateAuthorities = $certificateAuthorities;
  }
  
  public function getCertificateAuthorities()
  {
    return $this->certificateAuthorities;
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


class_alias(ListCertificateAuthoritiesResponse::class, 'Google_Service_CertificateAuthorityService_ListCertificateAuthoritiesResponse');
