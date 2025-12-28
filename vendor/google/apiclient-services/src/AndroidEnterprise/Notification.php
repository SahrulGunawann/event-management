<?php


namespace Google\Service\AndroidEnterprise;

class Notification extends \Google\Model
{
  public const NOTIFICATION_TYPE_unknown = 'unknown';
  
  public const NOTIFICATION_TYPE_testNotification = 'testNotification';
  
  public const NOTIFICATION_TYPE_productApproval = 'productApproval';
  
  public const NOTIFICATION_TYPE_installFailure = 'installFailure';
  
  public const NOTIFICATION_TYPE_appUpdate = 'appUpdate';
  
  public const NOTIFICATION_TYPE_newPermissions = 'newPermissions';
  
  public const NOTIFICATION_TYPE_appRestricionsSchemaChange = 'appRestricionsSchemaChange';
  
  public const NOTIFICATION_TYPE_productAvailabilityChange = 'productAvailabilityChange';
  
  public const NOTIFICATION_TYPE_newDevice = 'newDevice';
  
  public const NOTIFICATION_TYPE_deviceReportUpdate = 'deviceReportUpdate';
  
  public const NOTIFICATION_TYPE_enterpriseUpgrade = 'enterpriseUpgrade';
  protected $appRestrictionsSchemaChangeEventType = AppRestrictionsSchemaChangeEvent::class;
  protected $appRestrictionsSchemaChangeEventDataType = '';
  protected $appUpdateEventType = AppUpdateEvent::class;
  protected $appUpdateEventDataType = '';
  protected $deviceReportUpdateEventType = DeviceReportUpdateEvent::class;
  protected $deviceReportUpdateEventDataType = '';
  
  public $enterpriseId;
  protected $enterpriseUpgradeEventType = EnterpriseUpgradeEvent::class;
  protected $enterpriseUpgradeEventDataType = '';
  protected $installFailureEventType = InstallFailureEvent::class;
  protected $installFailureEventDataType = '';
  protected $newDeviceEventType = NewDeviceEvent::class;
  protected $newDeviceEventDataType = '';
  protected $newPermissionsEventType = NewPermissionsEvent::class;
  protected $newPermissionsEventDataType = '';
  
  public $notificationType;
  protected $productApprovalEventType = ProductApprovalEvent::class;
  protected $productApprovalEventDataType = '';
  protected $productAvailabilityChangeEventType = ProductAvailabilityChangeEvent::class;
  protected $productAvailabilityChangeEventDataType = '';
  
  public $timestampMillis;

  
  public function setAppRestrictionsSchemaChangeEvent(AppRestrictionsSchemaChangeEvent $appRestrictionsSchemaChangeEvent)
  {
    $this->appRestrictionsSchemaChangeEvent = $appRestrictionsSchemaChangeEvent;
  }
  
  public function getAppRestrictionsSchemaChangeEvent()
  {
    return $this->appRestrictionsSchemaChangeEvent;
  }
  
  public function setAppUpdateEvent(AppUpdateEvent $appUpdateEvent)
  {
    $this->appUpdateEvent = $appUpdateEvent;
  }
  
  public function getAppUpdateEvent()
  {
    return $this->appUpdateEvent;
  }
  
  public function setDeviceReportUpdateEvent(DeviceReportUpdateEvent $deviceReportUpdateEvent)
  {
    $this->deviceReportUpdateEvent = $deviceReportUpdateEvent;
  }
  
  public function getDeviceReportUpdateEvent()
  {
    return $this->deviceReportUpdateEvent;
  }
  
  public function setEnterpriseId($enterpriseId)
  {
    $this->enterpriseId = $enterpriseId;
  }
  
  public function getEnterpriseId()
  {
    return $this->enterpriseId;
  }
  
  public function setEnterpriseUpgradeEvent(EnterpriseUpgradeEvent $enterpriseUpgradeEvent)
  {
    $this->enterpriseUpgradeEvent = $enterpriseUpgradeEvent;
  }
  
  public function getEnterpriseUpgradeEvent()
  {
    return $this->enterpriseUpgradeEvent;
  }
  
  public function setInstallFailureEvent(InstallFailureEvent $installFailureEvent)
  {
    $this->installFailureEvent = $installFailureEvent;
  }
  
  public function getInstallFailureEvent()
  {
    return $this->installFailureEvent;
  }
  
  public function setNewDeviceEvent(NewDeviceEvent $newDeviceEvent)
  {
    $this->newDeviceEvent = $newDeviceEvent;
  }
  
  public function getNewDeviceEvent()
  {
    return $this->newDeviceEvent;
  }
  
  public function setNewPermissionsEvent(NewPermissionsEvent $newPermissionsEvent)
  {
    $this->newPermissionsEvent = $newPermissionsEvent;
  }
  
  public function getNewPermissionsEvent()
  {
    return $this->newPermissionsEvent;
  }
  
  public function setNotificationType($notificationType)
  {
    $this->notificationType = $notificationType;
  }
  
  public function getNotificationType()
  {
    return $this->notificationType;
  }
  
  public function setProductApprovalEvent(ProductApprovalEvent $productApprovalEvent)
  {
    $this->productApprovalEvent = $productApprovalEvent;
  }
  
  public function getProductApprovalEvent()
  {
    return $this->productApprovalEvent;
  }
  
  public function setProductAvailabilityChangeEvent(ProductAvailabilityChangeEvent $productAvailabilityChangeEvent)
  {
    $this->productAvailabilityChangeEvent = $productAvailabilityChangeEvent;
  }
  
  public function getProductAvailabilityChangeEvent()
  {
    return $this->productAvailabilityChangeEvent;
  }
  
  public function setTimestampMillis($timestampMillis)
  {
    $this->timestampMillis = $timestampMillis;
  }
  
  public function getTimestampMillis()
  {
    return $this->timestampMillis;
  }
}


class_alias(Notification::class, 'Google_Service_AndroidEnterprise_Notification');
