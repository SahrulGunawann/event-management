<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ContactDetails extends \Google\Model
{
  
  public $emailAddress;

  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ContactDetails::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ContactDetails');
