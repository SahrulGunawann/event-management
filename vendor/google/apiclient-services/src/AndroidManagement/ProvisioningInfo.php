<?php


namespace Google\Service\AndroidManagement;

class ProvisioningInfo extends \Google\Model
{
  
  public const MANAGEMENT_MODE_MANAGEMENT_MODE_UNSPECIFIED = 'MANAGEMENT_MODE_UNSPECIFIED';
  
  public const MANAGEMENT_MODE_DEVICE_OWNER = 'DEVICE_OWNER';
  
  public const MANAGEMENT_MODE_PROFILE_OWNER = 'PROFILE_OWNER';
  
  public const OWNERSHIP_OWNERSHIP_UNSPECIFIED = 'OWNERSHIP_UNSPECIFIED';
  
  public const OWNERSHIP_COMPANY_OWNED = 'COMPANY_OWNED';
  
  public const OWNERSHIP_PERSONALLY_OWNED = 'PERSONALLY_OWNED';
  
  public $apiLevel;
  
  public $authenticatedUserEmail;
  
  public $brand;
  
  public $enterprise;
  
  public $imei;
  
  public $managementMode;
  
  public $meid;
  
  public $model;
  
  public $name;
  
  public $ownership;
  
  public $serialNumber;

  
  public function setApiLevel($apiLevel)
  {
    $this->apiLevel = $apiLevel;
  }
  
  public function getApiLevel()
  {
    return $this->apiLevel;
  }
  
  public function setAuthenticatedUserEmail($authenticatedUserEmail)
  {
    $this->authenticatedUserEmail = $authenticatedUserEmail;
  }
  
  public function getAuthenticatedUserEmail()
  {
    return $this->authenticatedUserEmail;
  }
  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setEnterprise($enterprise)
  {
    $this->enterprise = $enterprise;
  }
  
  public function getEnterprise()
  {
    return $this->enterprise;
  }
  
  public function setImei($imei)
  {
    $this->imei = $imei;
  }
  
  public function getImei()
  {
    return $this->imei;
  }
  
  public function setManagementMode($managementMode)
  {
    $this->managementMode = $managementMode;
  }
  
  public function getManagementMode()
  {
    return $this->managementMode;
  }
  
  public function setMeid($meid)
  {
    $this->meid = $meid;
  }
  
  public function getMeid()
  {
    return $this->meid;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOwnership($ownership)
  {
    $this->ownership = $ownership;
  }
  
  public function getOwnership()
  {
    return $this->ownership;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
}


class_alias(ProvisioningInfo::class, 'Google_Service_AndroidManagement_ProvisioningInfo');
