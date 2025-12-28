<?php


namespace Google\Service\CertificateManager;

class ListDnsAuthorizationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $dnsAuthorizationsType = DnsAuthorization::class;
  protected $dnsAuthorizationsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDnsAuthorizations($dnsAuthorizations)
  {
    $this->dnsAuthorizations = $dnsAuthorizations;
  }
  
  public function getDnsAuthorizations()
  {
    return $this->dnsAuthorizations;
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


class_alias(ListDnsAuthorizationsResponse::class, 'Google_Service_CertificateManager_ListDnsAuthorizationsResponse');
