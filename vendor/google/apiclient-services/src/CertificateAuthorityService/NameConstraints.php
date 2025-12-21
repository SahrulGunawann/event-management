<?php


namespace Google\Service\CertificateAuthorityService;

class NameConstraints extends \Google\Collection
{
  protected $collection_key = 'permittedUris';
  
  public $critical;
  
  public $excludedDnsNames;
  
  public $excludedEmailAddresses;
  
  public $excludedIpRanges;
  
  public $excludedUris;
  
  public $permittedDnsNames;
  
  public $permittedEmailAddresses;
  
  public $permittedIpRanges;
  
  public $permittedUris;

  
  public function setCritical($critical)
  {
    $this->critical = $critical;
  }
  
  public function getCritical()
  {
    return $this->critical;
  }
  
  public function setExcludedDnsNames($excludedDnsNames)
  {
    $this->excludedDnsNames = $excludedDnsNames;
  }
  
  public function getExcludedDnsNames()
  {
    return $this->excludedDnsNames;
  }
  
  public function setExcludedEmailAddresses($excludedEmailAddresses)
  {
    $this->excludedEmailAddresses = $excludedEmailAddresses;
  }
  
  public function getExcludedEmailAddresses()
  {
    return $this->excludedEmailAddresses;
  }
  
  public function setExcludedIpRanges($excludedIpRanges)
  {
    $this->excludedIpRanges = $excludedIpRanges;
  }
  
  public function getExcludedIpRanges()
  {
    return $this->excludedIpRanges;
  }
  
  public function setExcludedUris($excludedUris)
  {
    $this->excludedUris = $excludedUris;
  }
  
  public function getExcludedUris()
  {
    return $this->excludedUris;
  }
  
  public function setPermittedDnsNames($permittedDnsNames)
  {
    $this->permittedDnsNames = $permittedDnsNames;
  }
  
  public function getPermittedDnsNames()
  {
    return $this->permittedDnsNames;
  }
  
  public function setPermittedEmailAddresses($permittedEmailAddresses)
  {
    $this->permittedEmailAddresses = $permittedEmailAddresses;
  }
  
  public function getPermittedEmailAddresses()
  {
    return $this->permittedEmailAddresses;
  }
  
  public function setPermittedIpRanges($permittedIpRanges)
  {
    $this->permittedIpRanges = $permittedIpRanges;
  }
  
  public function getPermittedIpRanges()
  {
    return $this->permittedIpRanges;
  }
  
  public function setPermittedUris($permittedUris)
  {
    $this->permittedUris = $permittedUris;
  }
  
  public function getPermittedUris()
  {
    return $this->permittedUris;
  }
}


class_alias(NameConstraints::class, 'Google_Service_CertificateAuthorityService_NameConstraints');
