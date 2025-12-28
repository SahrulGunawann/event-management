<?php


namespace Google\Service\ServiceControl;

class AuditLog extends \Google\Collection
{
  protected $collection_key = 'authorizationInfo';
  protected $authenticationInfoType = AuthenticationInfo::class;
  protected $authenticationInfoDataType = '';
  protected $authorizationInfoType = AuthorizationInfo::class;
  protected $authorizationInfoDataType = 'array';
  
  public $metadata;
  
  public $methodName;
  
  public $numResponseItems;
  protected $policyViolationInfoType = PolicyViolationInfo::class;
  protected $policyViolationInfoDataType = '';
  
  public $request;
  protected $requestMetadataType = RequestMetadata::class;
  protected $requestMetadataDataType = '';
  protected $resourceLocationType = ResourceLocation::class;
  protected $resourceLocationDataType = '';
  
  public $resourceName;
  
  public $resourceOriginalState;
  
  public $response;
  
  public $serviceData;
  
  public $serviceName;
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setAuthenticationInfo(AuthenticationInfo $authenticationInfo)
  {
    $this->authenticationInfo = $authenticationInfo;
  }
  
  public function getAuthenticationInfo()
  {
    return $this->authenticationInfo;
  }
  
  public function setAuthorizationInfo($authorizationInfo)
  {
    $this->authorizationInfo = $authorizationInfo;
  }
  
  public function getAuthorizationInfo()
  {
    return $this->authorizationInfo;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMethodName($methodName)
  {
    $this->methodName = $methodName;
  }
  
  public function getMethodName()
  {
    return $this->methodName;
  }
  
  public function setNumResponseItems($numResponseItems)
  {
    $this->numResponseItems = $numResponseItems;
  }
  
  public function getNumResponseItems()
  {
    return $this->numResponseItems;
  }
  
  public function setPolicyViolationInfo(PolicyViolationInfo $policyViolationInfo)
  {
    $this->policyViolationInfo = $policyViolationInfo;
  }
  
  public function getPolicyViolationInfo()
  {
    return $this->policyViolationInfo;
  }
  
  public function setRequest($request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
  
  public function setRequestMetadata(RequestMetadata $requestMetadata)
  {
    $this->requestMetadata = $requestMetadata;
  }
  
  public function getRequestMetadata()
  {
    return $this->requestMetadata;
  }
  
  public function setResourceLocation(ResourceLocation $resourceLocation)
  {
    $this->resourceLocation = $resourceLocation;
  }
  
  public function getResourceLocation()
  {
    return $this->resourceLocation;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setResourceOriginalState($resourceOriginalState)
  {
    $this->resourceOriginalState = $resourceOriginalState;
  }
  
  public function getResourceOriginalState()
  {
    return $this->resourceOriginalState;
  }
  
  public function setResponse($response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
  
  public function setServiceData($serviceData)
  {
    $this->serviceData = $serviceData;
  }
  
  public function getServiceData()
  {
    return $this->serviceData;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(AuditLog::class, 'Google_Service_ServiceControl_AuditLog');
