<?php


namespace Google\Service\Looker;

class ServiceAttachment extends \Google\Collection
{
  
  public const CONNECTION_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const CONNECTION_STATUS_ACCEPTED = 'ACCEPTED';
  
  public const CONNECTION_STATUS_PENDING = 'PENDING';
  
  public const CONNECTION_STATUS_REJECTED = 'REJECTED';
  
  public const CONNECTION_STATUS_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public const CONNECTION_STATUS_CLOSED = 'CLOSED';
  protected $collection_key = 'localFqdns';
  
  public $connectionStatus;
  
  public $failureReason;
  
  public $localFqdn;
  
  public $localFqdns;
  
  public $targetServiceAttachmentUri;

  
  public function setConnectionStatus($connectionStatus)
  {
    $this->connectionStatus = $connectionStatus;
  }
  
  public function getConnectionStatus()
  {
    return $this->connectionStatus;
  }
  
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  
  public function setLocalFqdn($localFqdn)
  {
    $this->localFqdn = $localFqdn;
  }
  
  public function getLocalFqdn()
  {
    return $this->localFqdn;
  }
  
  public function setLocalFqdns($localFqdns)
  {
    $this->localFqdns = $localFqdns;
  }
  
  public function getLocalFqdns()
  {
    return $this->localFqdns;
  }
  
  public function setTargetServiceAttachmentUri($targetServiceAttachmentUri)
  {
    $this->targetServiceAttachmentUri = $targetServiceAttachmentUri;
  }
  
  public function getTargetServiceAttachmentUri()
  {
    return $this->targetServiceAttachmentUri;
  }
}


class_alias(ServiceAttachment::class, 'Google_Service_Looker_ServiceAttachment');
