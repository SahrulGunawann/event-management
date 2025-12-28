<?php


namespace Google\Service\AccessApproval;

class AccessApprovalSettings extends \Google\Collection
{
  
  public const REQUEST_SCOPE_MAX_WIDTH_PREFERENCE_REQUEST_SCOPE_MAX_WIDTH_PREFERENCE_UNSPECIFIED = 'REQUEST_SCOPE_MAX_WIDTH_PREFERENCE_UNSPECIFIED';
  
  public const REQUEST_SCOPE_MAX_WIDTH_PREFERENCE_ORGANIZATION = 'ORGANIZATION';
  
  public const REQUEST_SCOPE_MAX_WIDTH_PREFERENCE_FOLDER = 'FOLDER';
  
  public const REQUEST_SCOPE_MAX_WIDTH_PREFERENCE_PROJECT = 'PROJECT';
  protected $collection_key = 'notificationEmails';
  
  public $activeKeyVersion;
  
  public $ancestorHasActiveKeyVersion;
  protected $approvalPolicyType = CustomerApprovalApprovalPolicy::class;
  protected $approvalPolicyDataType = '';
  protected $effectiveApprovalPolicyType = CustomerApprovalApprovalPolicy::class;
  protected $effectiveApprovalPolicyDataType = '';
  
  public $enrolledAncestor;
  protected $enrolledServicesType = EnrolledService::class;
  protected $enrolledServicesDataType = 'array';
  
  public $invalidKeyVersion;
  
  public $name;
  
  public $notificationEmails;
  
  public $notificationPubsubTopic;
  
  public $preferNoBroadApprovalRequests;
  
  public $preferredRequestExpirationDays;
  
  public $requestScopeMaxWidthPreference;
  
  public $requireCustomerVisibleJustification;

  
  public function setActiveKeyVersion($activeKeyVersion)
  {
    $this->activeKeyVersion = $activeKeyVersion;
  }
  
  public function getActiveKeyVersion()
  {
    return $this->activeKeyVersion;
  }
  
  public function setAncestorHasActiveKeyVersion($ancestorHasActiveKeyVersion)
  {
    $this->ancestorHasActiveKeyVersion = $ancestorHasActiveKeyVersion;
  }
  
  public function getAncestorHasActiveKeyVersion()
  {
    return $this->ancestorHasActiveKeyVersion;
  }
  
  public function setApprovalPolicy(CustomerApprovalApprovalPolicy $approvalPolicy)
  {
    $this->approvalPolicy = $approvalPolicy;
  }
  
  public function getApprovalPolicy()
  {
    return $this->approvalPolicy;
  }
  
  public function setEffectiveApprovalPolicy(CustomerApprovalApprovalPolicy $effectiveApprovalPolicy)
  {
    $this->effectiveApprovalPolicy = $effectiveApprovalPolicy;
  }
  
  public function getEffectiveApprovalPolicy()
  {
    return $this->effectiveApprovalPolicy;
  }
  
  public function setEnrolledAncestor($enrolledAncestor)
  {
    $this->enrolledAncestor = $enrolledAncestor;
  }
  
  public function getEnrolledAncestor()
  {
    return $this->enrolledAncestor;
  }
  
  public function setEnrolledServices($enrolledServices)
  {
    $this->enrolledServices = $enrolledServices;
  }
  
  public function getEnrolledServices()
  {
    return $this->enrolledServices;
  }
  
  public function setInvalidKeyVersion($invalidKeyVersion)
  {
    $this->invalidKeyVersion = $invalidKeyVersion;
  }
  
  public function getInvalidKeyVersion()
  {
    return $this->invalidKeyVersion;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationEmails($notificationEmails)
  {
    $this->notificationEmails = $notificationEmails;
  }
  
  public function getNotificationEmails()
  {
    return $this->notificationEmails;
  }
  
  public function setNotificationPubsubTopic($notificationPubsubTopic)
  {
    $this->notificationPubsubTopic = $notificationPubsubTopic;
  }
  
  public function getNotificationPubsubTopic()
  {
    return $this->notificationPubsubTopic;
  }
  
  public function setPreferNoBroadApprovalRequests($preferNoBroadApprovalRequests)
  {
    $this->preferNoBroadApprovalRequests = $preferNoBroadApprovalRequests;
  }
  
  public function getPreferNoBroadApprovalRequests()
  {
    return $this->preferNoBroadApprovalRequests;
  }
  
  public function setPreferredRequestExpirationDays($preferredRequestExpirationDays)
  {
    $this->preferredRequestExpirationDays = $preferredRequestExpirationDays;
  }
  
  public function getPreferredRequestExpirationDays()
  {
    return $this->preferredRequestExpirationDays;
  }
  
  public function setRequestScopeMaxWidthPreference($requestScopeMaxWidthPreference)
  {
    $this->requestScopeMaxWidthPreference = $requestScopeMaxWidthPreference;
  }
  
  public function getRequestScopeMaxWidthPreference()
  {
    return $this->requestScopeMaxWidthPreference;
  }
  
  public function setRequireCustomerVisibleJustification($requireCustomerVisibleJustification)
  {
    $this->requireCustomerVisibleJustification = $requireCustomerVisibleJustification;
  }
  
  public function getRequireCustomerVisibleJustification()
  {
    return $this->requireCustomerVisibleJustification;
  }
}


class_alias(AccessApprovalSettings::class, 'Google_Service_AccessApproval_AccessApprovalSettings');
