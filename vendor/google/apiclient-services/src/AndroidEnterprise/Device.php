<?php


namespace Google\Service\AndroidEnterprise;

class Device extends \Google\Model
{
  public const MANAGEMENT_TYPE_managedDevice = 'managedDevice';
  public const MANAGEMENT_TYPE_managedProfile = 'managedProfile';
  public const MANAGEMENT_TYPE_containerApp = 'containerApp';
  public const MANAGEMENT_TYPE_unmanagedProfile = 'unmanagedProfile';
  
  public $androidId;
  
  public $device;
  
  public $latestBuildFingerprint;
  
  public $maker;
  
  public $managementType;
  
  public $model;
  protected $policyType = Policy::class;
  protected $policyDataType = '';
  
  public $product;
  protected $reportType = DeviceReport::class;
  protected $reportDataType = '';
  
  public $retailBrand;
  
  public $sdkVersion;

  
  public function setAndroidId($androidId)
  {
    $this->androidId = $androidId;
  }
  
  public function getAndroidId()
  {
    return $this->androidId;
  }
  
  public function setDevice($device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
  
  public function setLatestBuildFingerprint($latestBuildFingerprint)
  {
    $this->latestBuildFingerprint = $latestBuildFingerprint;
  }
  
  public function getLatestBuildFingerprint()
  {
    return $this->latestBuildFingerprint;
  }
  
  public function setMaker($maker)
  {
    $this->maker = $maker;
  }
  
  public function getMaker()
  {
    return $this->maker;
  }
  
  public function setManagementType($managementType)
  {
    $this->managementType = $managementType;
  }
  
  public function getManagementType()
  {
    return $this->managementType;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setPolicy(Policy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setProduct($product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setReport(DeviceReport $report)
  {
    $this->report = $report;
  }
  
  public function getReport()
  {
    return $this->report;
  }
  
  public function setRetailBrand($retailBrand)
  {
    $this->retailBrand = $retailBrand;
  }
  
  public function getRetailBrand()
  {
    return $this->retailBrand;
  }
  
  public function setSdkVersion($sdkVersion)
  {
    $this->sdkVersion = $sdkVersion;
  }
  
  public function getSdkVersion()
  {
    return $this->sdkVersion;
  }
}


class_alias(Device::class, 'Google_Service_AndroidEnterprise_Device');
