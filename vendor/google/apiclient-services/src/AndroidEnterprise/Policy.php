<?php


namespace Google\Service\AndroidEnterprise;

class Policy extends \Google\Collection
{
  
  public const AUTO_UPDATE_POLICY_autoUpdatePolicyUnspecified = 'autoUpdatePolicyUnspecified';
  
  public const AUTO_UPDATE_POLICY_choiceToTheUser = 'choiceToTheUser';
  
  public const AUTO_UPDATE_POLICY_never = 'never';
  
  public const AUTO_UPDATE_POLICY_wifiOnly = 'wifiOnly';
  
  public const AUTO_UPDATE_POLICY_always = 'always';
  
  public const DEVICE_REPORT_POLICY_deviceReportPolicyUnspecified = 'deviceReportPolicyUnspecified';
  
  public const DEVICE_REPORT_POLICY_deviceReportDisabled = 'deviceReportDisabled';
  
  public const DEVICE_REPORT_POLICY_deviceReportEnabled = 'deviceReportEnabled';
  
  public const PRODUCT_AVAILABILITY_POLICY_productAvailabilityPolicyUnspecified = 'productAvailabilityPolicyUnspecified';
  
  public const PRODUCT_AVAILABILITY_POLICY_whitelist = 'whitelist';
  
  public const PRODUCT_AVAILABILITY_POLICY_all = 'all';
  protected $collection_key = 'productPolicy';
  
  public $autoUpdatePolicy;
  
  public $deviceReportPolicy;
  protected $maintenanceWindowType = MaintenanceWindow::class;
  protected $maintenanceWindowDataType = '';
  
  public $policyId;
  
  public $productAvailabilityPolicy;
  protected $productPolicyType = ProductPolicy::class;
  protected $productPolicyDataType = 'array';

  
  public function setAutoUpdatePolicy($autoUpdatePolicy)
  {
    $this->autoUpdatePolicy = $autoUpdatePolicy;
  }
  
  public function getAutoUpdatePolicy()
  {
    return $this->autoUpdatePolicy;
  }
  
  public function setDeviceReportPolicy($deviceReportPolicy)
  {
    $this->deviceReportPolicy = $deviceReportPolicy;
  }
  
  public function getDeviceReportPolicy()
  {
    return $this->deviceReportPolicy;
  }
  
  public function setMaintenanceWindow(MaintenanceWindow $maintenanceWindow)
  {
    $this->maintenanceWindow = $maintenanceWindow;
  }
  
  public function getMaintenanceWindow()
  {
    return $this->maintenanceWindow;
  }
  
  public function setPolicyId($policyId)
  {
    $this->policyId = $policyId;
  }
  
  public function getPolicyId()
  {
    return $this->policyId;
  }
  
  public function setProductAvailabilityPolicy($productAvailabilityPolicy)
  {
    $this->productAvailabilityPolicy = $productAvailabilityPolicy;
  }
  
  public function getProductAvailabilityPolicy()
  {
    return $this->productAvailabilityPolicy;
  }
  
  public function setProductPolicy($productPolicy)
  {
    $this->productPolicy = $productPolicy;
  }
  
  public function getProductPolicy()
  {
    return $this->productPolicy;
  }
}


class_alias(Policy::class, 'Google_Service_AndroidEnterprise_Policy');
