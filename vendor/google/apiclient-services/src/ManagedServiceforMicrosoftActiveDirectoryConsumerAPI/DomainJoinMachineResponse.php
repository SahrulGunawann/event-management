<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class DomainJoinMachineResponse extends \Google\Model
{
  
  public $domainJoinBlob;

  
  public function setDomainJoinBlob($domainJoinBlob)
  {
    $this->domainJoinBlob = $domainJoinBlob;
  }
  
  public function getDomainJoinBlob()
  {
    return $this->domainJoinBlob;
  }
}


class_alias(DomainJoinMachineResponse::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_DomainJoinMachineResponse');
