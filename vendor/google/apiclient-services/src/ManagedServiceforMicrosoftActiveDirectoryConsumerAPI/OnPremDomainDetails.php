<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class OnPremDomainDetails extends \Google\Model
{
  
  public $disableSidFiltering;
  
  public $domainName;

  
  public function setDisableSidFiltering($disableSidFiltering)
  {
    $this->disableSidFiltering = $disableSidFiltering;
  }
  
  public function getDisableSidFiltering()
  {
    return $this->disableSidFiltering;
  }
  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
}


class_alias(OnPremDomainDetails::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_OnPremDomainDetails');
