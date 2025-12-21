<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Indicator extends \Google\Collection
{
  protected $collection_key = 'uris';
  
  public $domains;
  
  public $ipAddresses;
  protected $signaturesType = GoogleCloudSecuritycenterV2ProcessSignature::class;
  protected $signaturesDataType = 'array';
  
  public $uris;

  
  public function setDomains($domains)
  {
    $this->domains = $domains;
  }
  
  public function getDomains()
  {
    return $this->domains;
  }
  
  public function setIpAddresses($ipAddresses)
  {
    $this->ipAddresses = $ipAddresses;
  }
  
  public function getIpAddresses()
  {
    return $this->ipAddresses;
  }
  
  public function setSignatures($signatures)
  {
    $this->signatures = $signatures;
  }
  
  public function getSignatures()
  {
    return $this->signatures;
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


class_alias(GoogleCloudSecuritycenterV2Indicator::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Indicator');
