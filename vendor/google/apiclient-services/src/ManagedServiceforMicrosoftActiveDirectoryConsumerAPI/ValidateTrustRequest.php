<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class ValidateTrustRequest extends \Google\Model
{
  protected $trustType = Trust::class;
  protected $trustDataType = '';

  
  public function setTrust(Trust $trust)
  {
    $this->trust = $trust;
  }
  
  public function getTrust()
  {
    return $this->trust;
  }
}


class_alias(ValidateTrustRequest::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_ValidateTrustRequest');
