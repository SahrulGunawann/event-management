<?php


namespace Google\Service\FirebaseHosting;

class CertVerification extends \Google\Model
{
  protected $dnsType = DnsUpdates::class;
  protected $dnsDataType = '';
  protected $httpType = HttpUpdate::class;
  protected $httpDataType = '';

  
  public function setDns(DnsUpdates $dns)
  {
    $this->dns = $dns;
  }
  
  public function getDns()
  {
    return $this->dns;
  }
  
  public function setHttp(HttpUpdate $http)
  {
    $this->http = $http;
  }
  
  public function getHttp()
  {
    return $this->http;
  }
}


class_alias(CertVerification::class, 'Google_Service_FirebaseHosting_CertVerification');
