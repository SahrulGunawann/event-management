<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1WorkloadEkmProvisioningResponse extends \Google\Model
{
  
  public const EKM_PROVISIONING_ERROR_DOMAIN_EKM_PROVISIONING_ERROR_DOMAIN_UNSPECIFIED = 'EKM_PROVISIONING_ERROR_DOMAIN_UNSPECIFIED';
  
  public const EKM_PROVISIONING_ERROR_DOMAIN_UNSPECIFIED_ERROR = 'UNSPECIFIED_ERROR';
  
  public const EKM_PROVISIONING_ERROR_DOMAIN_GOOGLE_SERVER_ERROR = 'GOOGLE_SERVER_ERROR';
  
  public const EKM_PROVISIONING_ERROR_DOMAIN_EXTERNAL_USER_ERROR = 'EXTERNAL_USER_ERROR';
  
  public const EKM_PROVISIONING_ERROR_DOMAIN_EXTERNAL_PARTNER_ERROR = 'EXTERNAL_PARTNER_ERROR';
  
  public const EKM_PROVISIONING_ERROR_DOMAIN_TIMEOUT_ERROR = 'TIMEOUT_ERROR';
  
  public const EKM_PROVISIONING_ERROR_MAPPING_EKM_PROVISIONING_ERROR_MAPPING_UNSPECIFIED = 'EKM_PROVISIONING_ERROR_MAPPING_UNSPECIFIED';
  
  public const EKM_PROVISIONING_ERROR_MAPPING_INVALID_SERVICE_ACCOUNT = 'INVALID_SERVICE_ACCOUNT';
  
  public const EKM_PROVISIONING_ERROR_MAPPING_MISSING_METRICS_SCOPE_ADMIN_PERMISSION = 'MISSING_METRICS_SCOPE_ADMIN_PERMISSION';
  
  public const EKM_PROVISIONING_ERROR_MAPPING_MISSING_EKM_CONNECTION_ADMIN_PERMISSION = 'MISSING_EKM_CONNECTION_ADMIN_PERMISSION';
  
  public const EKM_PROVISIONING_STATE_EKM_PROVISIONING_STATE_UNSPECIFIED = 'EKM_PROVISIONING_STATE_UNSPECIFIED';
  
  public const EKM_PROVISIONING_STATE_EKM_PROVISIONING_STATE_PENDING = 'EKM_PROVISIONING_STATE_PENDING';
  
  public const EKM_PROVISIONING_STATE_EKM_PROVISIONING_STATE_FAILED = 'EKM_PROVISIONING_STATE_FAILED';
  
  public const EKM_PROVISIONING_STATE_EKM_PROVISIONING_STATE_COMPLETED = 'EKM_PROVISIONING_STATE_COMPLETED';
  
  public $ekmProvisioningErrorDomain;
  
  public $ekmProvisioningErrorMapping;
  
  public $ekmProvisioningState;

  
  public function setEkmProvisioningErrorDomain($ekmProvisioningErrorDomain)
  {
    $this->ekmProvisioningErrorDomain = $ekmProvisioningErrorDomain;
  }
  
  public function getEkmProvisioningErrorDomain()
  {
    return $this->ekmProvisioningErrorDomain;
  }
  
  public function setEkmProvisioningErrorMapping($ekmProvisioningErrorMapping)
  {
    $this->ekmProvisioningErrorMapping = $ekmProvisioningErrorMapping;
  }
  
  public function getEkmProvisioningErrorMapping()
  {
    return $this->ekmProvisioningErrorMapping;
  }
  
  public function setEkmProvisioningState($ekmProvisioningState)
  {
    $this->ekmProvisioningState = $ekmProvisioningState;
  }
  
  public function getEkmProvisioningState()
  {
    return $this->ekmProvisioningState;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1WorkloadEkmProvisioningResponse::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1WorkloadEkmProvisioningResponse');
