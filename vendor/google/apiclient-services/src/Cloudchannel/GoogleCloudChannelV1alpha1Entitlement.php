<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1Entitlement extends \Google\Collection
{
  
  public const PROVISIONING_STATE_PROVISIONING_STATE_UNSPECIFIED = 'PROVISIONING_STATE_UNSPECIFIED';
  
  public const PROVISIONING_STATE_ACTIVE = 'ACTIVE';
  
  public const PROVISIONING_STATE_CANCELED = 'CANCELED';
  
  public const PROVISIONING_STATE_COMPLETE = 'COMPLETE';
  
  public const PROVISIONING_STATE_PENDING = 'PENDING';
  
  public const PROVISIONING_STATE_SUSPENDED = 'SUSPENDED';
  protected $collection_key = 'suspensionReasons';
  
  public $assignedUnits;
  protected $associationInfoType = GoogleCloudChannelV1alpha1AssociationInfo::class;
  protected $associationInfoDataType = '';
  
  public $billingAccount;
  
  public $channelPartnerId;
  protected $commitmentSettingsType = GoogleCloudChannelV1alpha1CommitmentSettings::class;
  protected $commitmentSettingsDataType = '';
  
  public $createTime;
  
  public $maxUnits;
  
  public $name;
  
  public $numUnits;
  
  public $offer;
  protected $parametersType = GoogleCloudChannelV1alpha1Parameter::class;
  protected $parametersDataType = 'array';
  
  public $priceReferenceId;
  protected $provisionedServiceType = GoogleCloudChannelV1alpha1ProvisionedService::class;
  protected $provisionedServiceDataType = '';
  
  public $provisioningState;
  
  public $purchaseOrderId;
  
  public $suspensionReasons;
  protected $trialSettingsType = GoogleCloudChannelV1alpha1TrialSettings::class;
  protected $trialSettingsDataType = '';
  
  public $updateTime;

  
  public function setAssignedUnits($assignedUnits)
  {
    $this->assignedUnits = $assignedUnits;
  }
  
  public function getAssignedUnits()
  {
    return $this->assignedUnits;
  }
  
  public function setAssociationInfo(GoogleCloudChannelV1alpha1AssociationInfo $associationInfo)
  {
    $this->associationInfo = $associationInfo;
  }
  
  public function getAssociationInfo()
  {
    return $this->associationInfo;
  }
  
  public function setBillingAccount($billingAccount)
  {
    $this->billingAccount = $billingAccount;
  }
  
  public function getBillingAccount()
  {
    return $this->billingAccount;
  }
  
  public function setChannelPartnerId($channelPartnerId)
  {
    $this->channelPartnerId = $channelPartnerId;
  }
  
  public function getChannelPartnerId()
  {
    return $this->channelPartnerId;
  }
  
  public function setCommitmentSettings(GoogleCloudChannelV1alpha1CommitmentSettings $commitmentSettings)
  {
    $this->commitmentSettings = $commitmentSettings;
  }
  
  public function getCommitmentSettings()
  {
    return $this->commitmentSettings;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setMaxUnits($maxUnits)
  {
    $this->maxUnits = $maxUnits;
  }
  
  public function getMaxUnits()
  {
    return $this->maxUnits;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumUnits($numUnits)
  {
    $this->numUnits = $numUnits;
  }
  
  public function getNumUnits()
  {
    return $this->numUnits;
  }
  
  public function setOffer($offer)
  {
    $this->offer = $offer;
  }
  
  public function getOffer()
  {
    return $this->offer;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setPriceReferenceId($priceReferenceId)
  {
    $this->priceReferenceId = $priceReferenceId;
  }
  
  public function getPriceReferenceId()
  {
    return $this->priceReferenceId;
  }
  
  public function setProvisionedService(GoogleCloudChannelV1alpha1ProvisionedService $provisionedService)
  {
    $this->provisionedService = $provisionedService;
  }
  
  public function getProvisionedService()
  {
    return $this->provisionedService;
  }
  
  public function setProvisioningState($provisioningState)
  {
    $this->provisioningState = $provisioningState;
  }
  
  public function getProvisioningState()
  {
    return $this->provisioningState;
  }
  
  public function setPurchaseOrderId($purchaseOrderId)
  {
    $this->purchaseOrderId = $purchaseOrderId;
  }
  
  public function getPurchaseOrderId()
  {
    return $this->purchaseOrderId;
  }
  
  public function setSuspensionReasons($suspensionReasons)
  {
    $this->suspensionReasons = $suspensionReasons;
  }
  
  public function getSuspensionReasons()
  {
    return $this->suspensionReasons;
  }
  
  public function setTrialSettings(GoogleCloudChannelV1alpha1TrialSettings $trialSettings)
  {
    $this->trialSettings = $trialSettings;
  }
  
  public function getTrialSettings()
  {
    return $this->trialSettings;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudChannelV1alpha1Entitlement::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1Entitlement');
