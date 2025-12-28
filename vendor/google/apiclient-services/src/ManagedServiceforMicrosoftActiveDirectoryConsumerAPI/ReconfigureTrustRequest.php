<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class ReconfigureTrustRequest extends \Google\Collection
{
  protected $collection_key = 'targetDnsIpAddresses';
  
  public $targetDnsIpAddresses;
  
  public $targetDomainName;

  
  public function setTargetDnsIpAddresses($targetDnsIpAddresses)
  {
    $this->targetDnsIpAddresses = $targetDnsIpAddresses;
  }
  
  public function getTargetDnsIpAddresses()
  {
    return $this->targetDnsIpAddresses;
  }
  
  public function setTargetDomainName($targetDomainName)
  {
    $this->targetDomainName = $targetDomainName;
  }
  
  public function getTargetDomainName()
  {
    return $this->targetDomainName;
  }
}


class_alias(ReconfigureTrustRequest::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_ReconfigureTrustRequest');
