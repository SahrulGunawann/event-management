<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1ThunderboltInfo extends \Google\Model
{
  
  public const SECURITY_LEVEL_THUNDERBOLT_SECURITY_LEVEL_UNSPECIFIED = 'THUNDERBOLT_SECURITY_LEVEL_UNSPECIFIED';
  
  public const SECURITY_LEVEL_THUNDERBOLT_SECURITY_NONE_LEVEL = 'THUNDERBOLT_SECURITY_NONE_LEVEL';
  
  public const SECURITY_LEVEL_THUNDERBOLT_SECURITY_USER_LEVEL = 'THUNDERBOLT_SECURITY_USER_LEVEL';
  
  public const SECURITY_LEVEL_THUNDERBOLT_SECURITY_SECURE_LEVEL = 'THUNDERBOLT_SECURITY_SECURE_LEVEL';
  
  public const SECURITY_LEVEL_THUNDERBOLT_SECURITY_DP_ONLY_LEVEL = 'THUNDERBOLT_SECURITY_DP_ONLY_LEVEL';
  
  public const SECURITY_LEVEL_THUNDERBOLT_SECURITY_USB_ONLY_LEVEL = 'THUNDERBOLT_SECURITY_USB_ONLY_LEVEL';
  
  public const SECURITY_LEVEL_THUNDERBOLT_SECURITY_NO_PCIE_LEVEL = 'THUNDERBOLT_SECURITY_NO_PCIE_LEVEL';
  
  public $securityLevel;

  
  public function setSecurityLevel($securityLevel)
  {
    $this->securityLevel = $securityLevel;
  }
  
  public function getSecurityLevel()
  {
    return $this->securityLevel;
  }
}


class_alias(GoogleChromeManagementV1ThunderboltInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1ThunderboltInfo');
