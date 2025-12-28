<?php


namespace Google\Service\NetworkManagement;

class AbortInfo extends \Google\Collection
{
  
  public const CAUSE_CAUSE_UNSPECIFIED = 'CAUSE_UNSPECIFIED';
  
  public const CAUSE_UNKNOWN_NETWORK = 'UNKNOWN_NETWORK';
  
  public const CAUSE_UNKNOWN_PROJECT = 'UNKNOWN_PROJECT';
  
  public const CAUSE_NO_EXTERNAL_IP = 'NO_EXTERNAL_IP';
  
  public const CAUSE_UNINTENDED_DESTINATION = 'UNINTENDED_DESTINATION';
  
  public const CAUSE_SOURCE_ENDPOINT_NOT_FOUND = 'SOURCE_ENDPOINT_NOT_FOUND';
  
  public const CAUSE_MISMATCHED_SOURCE_NETWORK = 'MISMATCHED_SOURCE_NETWORK';
  
  public const CAUSE_DESTINATION_ENDPOINT_NOT_FOUND = 'DESTINATION_ENDPOINT_NOT_FOUND';
  
  public const CAUSE_MISMATCHED_DESTINATION_NETWORK = 'MISMATCHED_DESTINATION_NETWORK';
  
  public const CAUSE_UNKNOWN_IP = 'UNKNOWN_IP';
  
  public const CAUSE_GOOGLE_MANAGED_SERVICE_UNKNOWN_IP = 'GOOGLE_MANAGED_SERVICE_UNKNOWN_IP';
  
  public const CAUSE_SOURCE_IP_ADDRESS_NOT_IN_SOURCE_NETWORK = 'SOURCE_IP_ADDRESS_NOT_IN_SOURCE_NETWORK';
  
  public const CAUSE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const CAUSE_PERMISSION_DENIED_NO_CLOUD_NAT_CONFIGS = 'PERMISSION_DENIED_NO_CLOUD_NAT_CONFIGS';
  
  public const CAUSE_PERMISSION_DENIED_NO_NEG_ENDPOINT_CONFIGS = 'PERMISSION_DENIED_NO_NEG_ENDPOINT_CONFIGS';
  
  public const CAUSE_PERMISSION_DENIED_NO_CLOUD_ROUTER_CONFIGS = 'PERMISSION_DENIED_NO_CLOUD_ROUTER_CONFIGS';
  
  public const CAUSE_NO_SOURCE_LOCATION = 'NO_SOURCE_LOCATION';
  
  public const CAUSE_INVALID_ARGUMENT = 'INVALID_ARGUMENT';
  
  public const CAUSE_TRACE_TOO_LONG = 'TRACE_TOO_LONG';
  
  public const CAUSE_INTERNAL_ERROR = 'INTERNAL_ERROR';
  
  public const CAUSE_UNSUPPORTED = 'UNSUPPORTED';
  
  public const CAUSE_MISMATCHED_IP_VERSION = 'MISMATCHED_IP_VERSION';
  
  public const CAUSE_GKE_KONNECTIVITY_PROXY_UNSUPPORTED = 'GKE_KONNECTIVITY_PROXY_UNSUPPORTED';
  
  public const CAUSE_RESOURCE_CONFIG_NOT_FOUND = 'RESOURCE_CONFIG_NOT_FOUND';
  
  public const CAUSE_VM_INSTANCE_CONFIG_NOT_FOUND = 'VM_INSTANCE_CONFIG_NOT_FOUND';
  
  public const CAUSE_NETWORK_CONFIG_NOT_FOUND = 'NETWORK_CONFIG_NOT_FOUND';
  
  public const CAUSE_FIREWALL_CONFIG_NOT_FOUND = 'FIREWALL_CONFIG_NOT_FOUND';
  
  public const CAUSE_ROUTE_CONFIG_NOT_FOUND = 'ROUTE_CONFIG_NOT_FOUND';
  
  public const CAUSE_GOOGLE_MANAGED_SERVICE_AMBIGUOUS_PSC_ENDPOINT = 'GOOGLE_MANAGED_SERVICE_AMBIGUOUS_PSC_ENDPOINT';
  
  public const CAUSE_GOOGLE_MANAGED_SERVICE_AMBIGUOUS_ENDPOINT = 'GOOGLE_MANAGED_SERVICE_AMBIGUOUS_ENDPOINT';
  
  public const CAUSE_SOURCE_PSC_CLOUD_SQL_UNSUPPORTED = 'SOURCE_PSC_CLOUD_SQL_UNSUPPORTED';
  
  public const CAUSE_SOURCE_REDIS_CLUSTER_UNSUPPORTED = 'SOURCE_REDIS_CLUSTER_UNSUPPORTED';
  
  public const CAUSE_SOURCE_REDIS_INSTANCE_UNSUPPORTED = 'SOURCE_REDIS_INSTANCE_UNSUPPORTED';
  
  public const CAUSE_SOURCE_FORWARDING_RULE_UNSUPPORTED = 'SOURCE_FORWARDING_RULE_UNSUPPORTED';
  
  public const CAUSE_NON_ROUTABLE_IP_ADDRESS = 'NON_ROUTABLE_IP_ADDRESS';
  
  public const CAUSE_UNKNOWN_ISSUE_IN_GOOGLE_MANAGED_PROJECT = 'UNKNOWN_ISSUE_IN_GOOGLE_MANAGED_PROJECT';
  
  public const CAUSE_UNSUPPORTED_GOOGLE_MANAGED_PROJECT_CONFIG = 'UNSUPPORTED_GOOGLE_MANAGED_PROJECT_CONFIG';
  
  public const CAUSE_NO_SERVERLESS_IP_RANGES = 'NO_SERVERLESS_IP_RANGES';
  
  public const CAUSE_IP_VERSION_PROTOCOL_MISMATCH = 'IP_VERSION_PROTOCOL_MISMATCH';
  protected $collection_key = 'projectsMissingPermission';
  
  public $cause;
  
  public $ipAddress;
  
  public $projectsMissingPermission;
  
  public $resourceUri;

  
  public function setCause($cause)
  {
    $this->cause = $cause;
  }
  
  public function getCause()
  {
    return $this->cause;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setProjectsMissingPermission($projectsMissingPermission)
  {
    $this->projectsMissingPermission = $projectsMissingPermission;
  }
  
  public function getProjectsMissingPermission()
  {
    return $this->projectsMissingPermission;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
}


class_alias(AbortInfo::class, 'Google_Service_NetworkManagement_AbortInfo');
