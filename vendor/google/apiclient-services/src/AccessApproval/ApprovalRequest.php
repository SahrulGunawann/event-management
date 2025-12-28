<?php


namespace Google\Service\AccessApproval;

class ApprovalRequest extends \Google\Model
{
  protected $approveType = ApproveDecision::class;
  protected $approveDataType = '';
  protected $dismissType = DismissDecision::class;
  protected $dismissDataType = '';
  
  public $name;
  
  public $requestTime;
  protected $requestedAugmentedInfoType = AugmentedInfo::class;
  protected $requestedAugmentedInfoDataType = '';
  
  public $requestedDuration;
  
  public $requestedExpiration;
  protected $requestedLocationsType = AccessLocations::class;
  protected $requestedLocationsDataType = '';
  protected $requestedReasonType = AccessReason::class;
  protected $requestedReasonDataType = '';
  
  public $requestedResourceName;
  protected $requestedResourcePropertiesType = ResourceProperties::class;
  protected $requestedResourcePropertiesDataType = '';

  
  public function setApprove(ApproveDecision $approve)
  {
    $this->approve = $approve;
  }
  
  public function getApprove()
  {
    return $this->approve;
  }
  
  public function setDismiss(DismissDecision $dismiss)
  {
    $this->dismiss = $dismiss;
  }
  
  public function getDismiss()
  {
    return $this->dismiss;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRequestTime($requestTime)
  {
    $this->requestTime = $requestTime;
  }
  
  public function getRequestTime()
  {
    return $this->requestTime;
  }
  
  public function setRequestedAugmentedInfo(AugmentedInfo $requestedAugmentedInfo)
  {
    $this->requestedAugmentedInfo = $requestedAugmentedInfo;
  }
  
  public function getRequestedAugmentedInfo()
  {
    return $this->requestedAugmentedInfo;
  }
  
  public function setRequestedDuration($requestedDuration)
  {
    $this->requestedDuration = $requestedDuration;
  }
  
  public function getRequestedDuration()
  {
    return $this->requestedDuration;
  }
  
  public function setRequestedExpiration($requestedExpiration)
  {
    $this->requestedExpiration = $requestedExpiration;
  }
  
  public function getRequestedExpiration()
  {
    return $this->requestedExpiration;
  }
  
  public function setRequestedLocations(AccessLocations $requestedLocations)
  {
    $this->requestedLocations = $requestedLocations;
  }
  
  public function getRequestedLocations()
  {
    return $this->requestedLocations;
  }
  
  public function setRequestedReason(AccessReason $requestedReason)
  {
    $this->requestedReason = $requestedReason;
  }
  
  public function getRequestedReason()
  {
    return $this->requestedReason;
  }
  
  public function setRequestedResourceName($requestedResourceName)
  {
    $this->requestedResourceName = $requestedResourceName;
  }
  
  public function getRequestedResourceName()
  {
    return $this->requestedResourceName;
  }
  
  public function setRequestedResourceProperties(ResourceProperties $requestedResourceProperties)
  {
    $this->requestedResourceProperties = $requestedResourceProperties;
  }
  
  public function getRequestedResourceProperties()
  {
    return $this->requestedResourceProperties;
  }
}


class_alias(ApprovalRequest::class, 'Google_Service_AccessApproval_ApprovalRequest');
