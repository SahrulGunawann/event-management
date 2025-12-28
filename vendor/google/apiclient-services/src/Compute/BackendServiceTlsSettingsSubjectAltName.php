<?php


namespace Google\Service\Compute;

class BackendServiceTlsSettingsSubjectAltName extends \Google\Model
{
  
  public $dnsName;
  
  public $uniformResourceIdentifier;

  
  public function setDnsName($dnsName)
  {
    $this->dnsName = $dnsName;
  }
  
  public function getDnsName()
  {
    return $this->dnsName;
  }
  
  public function setUniformResourceIdentifier($uniformResourceIdentifier)
  {
    $this->uniformResourceIdentifier = $uniformResourceIdentifier;
  }
  
  public function getUniformResourceIdentifier()
  {
    return $this->uniformResourceIdentifier;
  }
}


class_alias(BackendServiceTlsSettingsSubjectAltName::class, 'Google_Service_Compute_BackendServiceTlsSettingsSubjectAltName');
