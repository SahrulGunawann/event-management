<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class AttachTrustRequest extends \Google\Model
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


class_alias(AttachTrustRequest::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_AttachTrustRequest');
