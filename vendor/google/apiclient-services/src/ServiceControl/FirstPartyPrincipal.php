<?php


namespace Google\Service\ServiceControl;

class FirstPartyPrincipal extends \Google\Model
{
  
  public $principalEmail;
  
  public $serviceMetadata;

  
  public function setPrincipalEmail($principalEmail)
  {
    $this->principalEmail = $principalEmail;
  }
  
  public function getPrincipalEmail()
  {
    return $this->principalEmail;
  }
  
  public function setServiceMetadata($serviceMetadata)
  {
    $this->serviceMetadata = $serviceMetadata;
  }
  
  public function getServiceMetadata()
  {
    return $this->serviceMetadata;
  }
}


class_alias(FirstPartyPrincipal::class, 'Google_Service_ServiceControl_FirstPartyPrincipal');
