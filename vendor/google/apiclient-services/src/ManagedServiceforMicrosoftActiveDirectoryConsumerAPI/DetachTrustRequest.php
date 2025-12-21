<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class DetachTrustRequest extends \Google\Model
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


class_alias(DetachTrustRequest::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_DetachTrustRequest');
