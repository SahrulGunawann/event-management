<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1OperationMetadata extends \Google\Model
{
  
  public const OPERATION_TYPE_OPERATION_TYPE_UNSPECIFIED = 'OPERATION_TYPE_UNSPECIFIED';
  
  public const OPERATION_TYPE_CREATE_ENTITLEMENT = 'CREATE_ENTITLEMENT';
  
  public const OPERATION_TYPE_CHANGE_QUANTITY = 'CHANGE_QUANTITY';
  
  public const OPERATION_TYPE_CHANGE_RENEWAL_SETTINGS = 'CHANGE_RENEWAL_SETTINGS';
  
  public const OPERATION_TYPE_CHANGE_PLAN = 'CHANGE_PLAN';
  
  public const OPERATION_TYPE_START_PAID_SERVICE = 'START_PAID_SERVICE';
  
  public const OPERATION_TYPE_CHANGE_SKU = 'CHANGE_SKU';
  
  public const OPERATION_TYPE_ACTIVATE_ENTITLEMENT = 'ACTIVATE_ENTITLEMENT';
  
  public const OPERATION_TYPE_SUSPEND_ENTITLEMENT = 'SUSPEND_ENTITLEMENT';
  
  public const OPERATION_TYPE_CANCEL_ENTITLEMENT = 'CANCEL_ENTITLEMENT';
  
  public const OPERATION_TYPE_TRANSFER_ENTITLEMENTS = 'TRANSFER_ENTITLEMENTS';
  
  public const OPERATION_TYPE_TRANSFER_ENTITLEMENTS_TO_GOOGLE = 'TRANSFER_ENTITLEMENTS_TO_GOOGLE';
  
  public const OPERATION_TYPE_CHANGE_OFFER = 'CHANGE_OFFER';
  
  public const OPERATION_TYPE_CHANGE_PARAMETERS = 'CHANGE_PARAMETERS';
  
  public const OPERATION_TYPE_PROVISION_CLOUD_IDENTITY = 'PROVISION_CLOUD_IDENTITY';
  
  public $operationType;

  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
}


class_alias(GoogleCloudChannelV1alpha1OperationMetadata::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1OperationMetadata');
