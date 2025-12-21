<?php


namespace Google\Service\DeploymentManager;

class DeploymentmanagerResourceWarnings extends \Google\Collection
{
  
  public const CODE_DEPRECATED_RESOURCE_USED = 'DEPRECATED_RESOURCE_USED';
  
  public const CODE_NO_RESULTS_ON_PAGE = 'NO_RESULTS_ON_PAGE';
  
  public const CODE_UNREACHABLE = 'UNREACHABLE';
  
  public const CODE_NEXT_HOP_ADDRESS_NOT_ASSIGNED = 'NEXT_HOP_ADDRESS_NOT_ASSIGNED';
  
  public const CODE_NEXT_HOP_INSTANCE_NOT_FOUND = 'NEXT_HOP_INSTANCE_NOT_FOUND';
  
  public const CODE_NEXT_HOP_INSTANCE_NOT_ON_NETWORK = 'NEXT_HOP_INSTANCE_NOT_ON_NETWORK';
  
  public const CODE_NEXT_HOP_CANNOT_IP_FORWARD = 'NEXT_HOP_CANNOT_IP_FORWARD';
  
  public const CODE_NEXT_HOP_NOT_RUNNING = 'NEXT_HOP_NOT_RUNNING';
  
  public const CODE_INJECTED_KERNELS_DEPRECATED = 'INJECTED_KERNELS_DEPRECATED';
  
  public const CODE_REQUIRED_TOS_AGREEMENT = 'REQUIRED_TOS_AGREEMENT';
  
  public const CODE_DISK_SIZE_LARGER_THAN_IMAGE_SIZE = 'DISK_SIZE_LARGER_THAN_IMAGE_SIZE';
  
  public const CODE_RESOURCE_NOT_DELETED = 'RESOURCE_NOT_DELETED';
  
  public const CODE_SINGLE_INSTANCE_PROPERTY_TEMPLATE = 'SINGLE_INSTANCE_PROPERTY_TEMPLATE';
  
  public const CODE_NOT_CRITICAL_ERROR = 'NOT_CRITICAL_ERROR';
  
  public const CODE_CLEANUP_FAILED = 'CLEANUP_FAILED';
  
  public const CODE_FIELD_VALUE_OVERRIDEN = 'FIELD_VALUE_OVERRIDEN';
  
  public const CODE_RESOURCE_IN_USE_BY_OTHER_RESOURCE_WARNING = 'RESOURCE_IN_USE_BY_OTHER_RESOURCE_WARNING';
  
  public const CODE_NETWORK_ENDPOINT_NOT_DETACHED = 'NETWORK_ENDPOINT_NOT_DETACHED';
  
  public const CODE_PAGE_MISSING_RESULTS = 'PAGE_MISSING_RESULTS';
  
  public const CODE_SSL_POLICY_ENABLED_FEATURES_NOT_FETCHED = 'SSL_POLICY_ENABLED_FEATURES_NOT_FETCHED';
  
  public const CODE_RESOURCE_NOT_FOUND_WARNING = 'RESOURCE_NOT_FOUND_WARNING';
  
  public const CODE_MISSING_TYPE_DEPENDENCY = 'MISSING_TYPE_DEPENDENCY';
  
  public const CODE_EXTERNAL_API_WARNING = 'EXTERNAL_API_WARNING';
  
  public const CODE_SCHEMA_VALIDATION_IGNORED = 'SCHEMA_VALIDATION_IGNORED';
  
  public const CODE_UNDECLARED_PROPERTIES = 'UNDECLARED_PROPERTIES';
  
  public const CODE_EXPERIMENTAL_TYPE_USED = 'EXPERIMENTAL_TYPE_USED';
  
  public const CODE_DEPRECATED_TYPE_USED = 'DEPRECATED_TYPE_USED';
  
  public const CODE_PARTIAL_SUCCESS = 'PARTIAL_SUCCESS';
  
  public const CODE_LARGE_DEPLOYMENT_WARNING = 'LARGE_DEPLOYMENT_WARNING';
  
  public const CODE_NEXT_HOP_INSTANCE_HAS_NO_IPV6_INTERFACE = 'NEXT_HOP_INSTANCE_HAS_NO_IPV6_INTERFACE';
  
  public const CODE_INVALID_HEALTH_CHECK_FOR_DYNAMIC_WIEGHTED_LB = 'INVALID_HEALTH_CHECK_FOR_DYNAMIC_WIEGHTED_LB';
  
  public const CODE_LIST_OVERHEAD_QUOTA_EXCEED = 'LIST_OVERHEAD_QUOTA_EXCEED';
  
  public const CODE_QUOTA_INFO_UNAVAILABLE = 'QUOTA_INFO_UNAVAILABLE';
  
  public const CODE_RESOURCE_USES_GLOBAL_DNS = 'RESOURCE_USES_GLOBAL_DNS';
  
  public const CODE_RATE_LIMIT_EXCEEDED = 'RATE_LIMIT_EXCEEDED';
  
  public const CODE_UPCOMING_MAINTENANCES_UNAVAILABLE = 'UPCOMING_MAINTENANCES_UNAVAILABLE';
  
  public const CODE_RESERVED_ENTRY_136 = 'RESERVED_ENTRY_136';
  public const CODE_RESERVED_ENTRY_139 = 'RESERVED_ENTRY_139';
  public const CODE_RESERVED_ENTRY_141 = 'RESERVED_ENTRY_141';
  public const CODE_RESERVED_ENTRY_142 = 'RESERVED_ENTRY_142';
  public const CODE_RESERVED_ENTRY_143 = 'RESERVED_ENTRY_143';
  protected $collection_key = 'data';
  
  public $code;
  protected $dataType = DeploymentmanagerResourceWarningsData::class;
  protected $dataDataType = 'array';
  
  public $message;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(DeploymentmanagerResourceWarnings::class, 'Google_Service_DeploymentManager_DeploymentmanagerResourceWarnings');
