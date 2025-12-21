<?php


namespace Google\Service\CertificateAuthorityService;

class SubjectAltNames extends \Google\Collection
{
  protected $collection_key = 'uris';
  protected $customSansType = X509Extension::class;
  protected $customSansDataType = 'array';
  
  public $dnsNames;
  
  public $emailAddresses;
  
  public $ipAddresses;
  
  public $uris;

  
  public function setCustomSans($customSans)
  {
    $this->customSans = $customSans;
  }
  
  public function getCustomSans()
  {
    return $this->customSans;
  }
  
  public function setDnsNames($dnsNames)
  {
    $this->dnsNames = $dnsNames;
  }
  
  public function getDnsNames()
  {
    return $this->dnsNames;
  }
  
  public function setEmailAddresses($emailAddresses)
  {
    $this->emailAddresses = $emailAddresses;
  }
  
  public function getEmailAddresses()
  {
    return $this->emailAddresses;
  }
  
  public function setIpAddresses($ipAddresses)
  {
    $this->ipAddresses = $ipAddresses;
  }
  
  public function getIpAddresses()
  {
    return $this->ipAddresses;
  }
  
  public function setUris($uris)
  {
    $this->uris = $uris;
  }
  
  public function getUris()
  {
    return $this->uris;
  }
}


class_alias(SubjectAltNames::class, 'Google_Service_CertificateAuthorityService_SubjectAltNames');
