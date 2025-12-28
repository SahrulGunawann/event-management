<?php


namespace Google\Service\FirebaseAppHosting;

class DomainOperationMetadata extends \Google\Model
{
  
  public $apiVersion;
  
  public $createTime;
  protected $customDomainOperationMetadataType = CustomDomainOperationMetadata::class;
  protected $customDomainOperationMetadataDataType = '';
  
  public $endTime;
  
  public $requestedCancellation;
  
  public $statusMessage;
  
  public $target;
  
  public $verb;

  
  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  
  public function getApiVersion()
  {
    return $this->apiVersion;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomDomainOperationMetadata(CustomDomainOperationMetadata $customDomainOperationMetadata)
  {
    $this->customDomainOperationMetadata = $customDomainOperationMetadata;
  }
  
  public function getCustomDomainOperationMetadata()
  {
    return $this->customDomainOperationMetadata;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setRequestedCancellation($requestedCancellation)
  {
    $this->requestedCancellation = $requestedCancellation;
  }
  
  public function getRequestedCancellation()
  {
    return $this->requestedCancellation;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
  
  public function setVerb($verb)
  {
    $this->verb = $verb;
  }
  
  public function getVerb()
  {
    return $this->verb;
  }
}


class_alias(DomainOperationMetadata::class, 'Google_Service_FirebaseAppHosting_DomainOperationMetadata');
