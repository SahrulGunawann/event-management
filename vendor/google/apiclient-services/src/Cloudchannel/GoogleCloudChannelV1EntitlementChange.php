<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1EntitlementChange extends \Google\Collection
{
  
  public const ACTIVATION_REASON_ACTIVATION_REASON_UNSPECIFIED = 'ACTIVATION_REASON_UNSPECIFIED';
  
  public const ACTIVATION_REASON_RESELLER_REVOKED_SUSPENSION = 'RESELLER_REVOKED_SUSPENSION';
  
  public const ACTIVATION_REASON_CUSTOMER_ACCEPTED_PENDING_TOS = 'CUSTOMER_ACCEPTED_PENDING_TOS';
  
  public const ACTIVATION_REASON_RENEWAL_SETTINGS_CHANGED = 'RENEWAL_SETTINGS_CHANGED';
  
  public const ACTIVATION_REASON_OTHER_ACTIVATION_REASON = 'OTHER_ACTIVATION_REASON';
  
  public const CANCELLATION_REASON_CANCELLATION_REASON_UNSPECIFIED = 'CANCELLATION_REASON_UNSPECIFIED';
  
  public const CANCELLATION_REASON_SERVICE_TERMINATED = 'SERVICE_TERMINATED';
  
  public const CANCELLATION_REASON_RELATIONSHIP_ENDED = 'RELATIONSHIP_ENDED';
  
  public const CANCELLATION_REASON_PARTIAL_TRANSFER = 'PARTIAL_TRANSFER';
  
  public const CHANGE_TYPE_CHANGE_TYPE_UNSPECIFIED = 'CHANGE_TYPE_UNSPECIFIED';
  
  public const CHANGE_TYPE_CREATED = 'CREATED';
  
  public const CHANGE_TYPE_PRICE_PLAN_SWITCHED = 'PRICE_PLAN_SWITCHED';
  
  public const CHANGE_TYPE_COMMITMENT_CHANGED = 'COMMITMENT_CHANGED';
  
  public const CHANGE_TYPE_RENEWED = 'RENEWED';
  
  public const CHANGE_TYPE_SUSPENDED = 'SUSPENDED';
  
  public const CHANGE_TYPE_ACTIVATED = 'ACTIVATED';
  
  public const CHANGE_TYPE_CANCELLED = 'CANCELLED';
  
  public const CHANGE_TYPE_SKU_CHANGED = 'SKU_CHANGED';
  
  public const CHANGE_TYPE_RENEWAL_SETTING_CHANGED = 'RENEWAL_SETTING_CHANGED';
  
  public const CHANGE_TYPE_PAID_SUBSCRIPTION_STARTED = 'PAID_SUBSCRIPTION_STARTED';
  
  public const CHANGE_TYPE_LICENSE_CAP_CHANGED = 'LICENSE_CAP_CHANGED';
  
  public const CHANGE_TYPE_SUSPENSION_DETAILS_CHANGED = 'SUSPENSION_DETAILS_CHANGED';
  
  public const CHANGE_TYPE_TRIAL_END_DATE_EXTENDED = 'TRIAL_END_DATE_EXTENDED';
  
  public const CHANGE_TYPE_TRIAL_STARTED = 'TRIAL_STARTED';
  
  public const OPERATOR_TYPE_OPERATOR_TYPE_UNSPECIFIED = 'OPERATOR_TYPE_UNSPECIFIED';
  
  public const OPERATOR_TYPE_CUSTOMER_SERVICE_REPRESENTATIVE = 'CUSTOMER_SERVICE_REPRESENTATIVE';
  
  public const OPERATOR_TYPE_SYSTEM = 'SYSTEM';
  
  public const OPERATOR_TYPE_CUSTOMER = 'CUSTOMER';
  
  public const OPERATOR_TYPE_RESELLER = 'RESELLER';
  
  public const SUSPENSION_REASON_SUSPENSION_REASON_UNSPECIFIED = 'SUSPENSION_REASON_UNSPECIFIED';
  
  public const SUSPENSION_REASON_RESELLER_INITIATED = 'RESELLER_INITIATED';
  
  public const SUSPENSION_REASON_TRIAL_ENDED = 'TRIAL_ENDED';
  
  public const SUSPENSION_REASON_RENEWAL_WITH_TYPE_CANCEL = 'RENEWAL_WITH_TYPE_CANCEL';
  
  public const SUSPENSION_REASON_PENDING_TOS_ACCEPTANCE = 'PENDING_TOS_ACCEPTANCE';
  
  public const SUSPENSION_REASON_OTHER = 'OTHER';
  protected $collection_key = 'parameters';
  
  public $activationReason;
  
  public $cancellationReason;
  
  public $changeType;
  
  public $createTime;
  
  public $entitlement;
  
  public $offer;
  
  public $operator;
  
  public $operatorType;
  
  public $otherChangeReason;
  protected $parametersType = GoogleCloudChannelV1Parameter::class;
  protected $parametersDataType = 'array';
  protected $provisionedServiceType = GoogleCloudChannelV1ProvisionedService::class;
  protected $provisionedServiceDataType = '';
  
  public $suspensionReason;

  
  public function setActivationReason($activationReason)
  {
    $this->activationReason = $activationReason;
  }
  
  public function getActivationReason()
  {
    return $this->activationReason;
  }
  
  public function setCancellationReason($cancellationReason)
  {
    $this->cancellationReason = $cancellationReason;
  }
  
  public function getCancellationReason()
  {
    return $this->cancellationReason;
  }
  
  public function setChangeType($changeType)
  {
    $this->changeType = $changeType;
  }
  
  public function getChangeType()
  {
    return $this->changeType;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEntitlement($entitlement)
  {
    $this->entitlement = $entitlement;
  }
  
  public function getEntitlement()
  {
    return $this->entitlement;
  }
  
  public function setOffer($offer)
  {
    $this->offer = $offer;
  }
  
  public function getOffer()
  {
    return $this->offer;
  }
  
  public function setOperator($operator)
  {
    $this->operator = $operator;
  }
  
  public function getOperator()
  {
    return $this->operator;
  }
  
  public function setOperatorType($operatorType)
  {
    $this->operatorType = $operatorType;
  }
  
  public function getOperatorType()
  {
    return $this->operatorType;
  }
  
  public function setOtherChangeReason($otherChangeReason)
  {
    $this->otherChangeReason = $otherChangeReason;
  }
  
  public function getOtherChangeReason()
  {
    return $this->otherChangeReason;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setProvisionedService(GoogleCloudChannelV1ProvisionedService $provisionedService)
  {
    $this->provisionedService = $provisionedService;
  }
  
  public function getProvisionedService()
  {
    return $this->provisionedService;
  }
  
  public function setSuspensionReason($suspensionReason)
  {
    $this->suspensionReason = $suspensionReason;
  }
  
  public function getSuspensionReason()
  {
    return $this->suspensionReason;
  }
}


class_alias(GoogleCloudChannelV1EntitlementChange::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1EntitlementChange');
