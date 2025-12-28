<?php


namespace Google\Service\CloudDomains;

class RetrieveGoogleDomainsForwardingConfigResponse extends \Google\Collection
{
  protected $collection_key = 'emailForwardings';
  protected $domainForwardingsType = DomainForwarding::class;
  protected $domainForwardingsDataType = 'array';
  protected $emailForwardingsType = EmailForwarding::class;
  protected $emailForwardingsDataType = 'array';

  
  public function setDomainForwardings($domainForwardings)
  {
    $this->domainForwardings = $domainForwardings;
  }
  
  public function getDomainForwardings()
  {
    return $this->domainForwardings;
  }
  
  public function setEmailForwardings($emailForwardings)
  {
    $this->emailForwardings = $emailForwardings;
  }
  
  public function getEmailForwardings()
  {
    return $this->emailForwardings;
  }
}


class_alias(RetrieveGoogleDomainsForwardingConfigResponse::class, 'Google_Service_CloudDomains_RetrieveGoogleDomainsForwardingConfigResponse');
