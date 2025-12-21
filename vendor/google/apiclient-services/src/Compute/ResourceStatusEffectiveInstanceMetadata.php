<?php


namespace Google\Service\Compute;

class ResourceStatusEffectiveInstanceMetadata extends \Google\Model
{
  
  public $blockProjectSshKeysMetadataValue;
  
  public $enableGuestAttributesMetadataValue;
  
  public $enableOsInventoryMetadataValue;
  
  public $enableOsconfigMetadataValue;
  
  public $enableOsloginMetadataValue;
  
  public $serialPortEnableMetadataValue;
  
  public $serialPortLoggingEnableMetadataValue;
  
  public $vmDnsSettingMetadataValue;

  
  public function setBlockProjectSshKeysMetadataValue($blockProjectSshKeysMetadataValue)
  {
    $this->blockProjectSshKeysMetadataValue = $blockProjectSshKeysMetadataValue;
  }
  
  public function getBlockProjectSshKeysMetadataValue()
  {
    return $this->blockProjectSshKeysMetadataValue;
  }
  
  public function setEnableGuestAttributesMetadataValue($enableGuestAttributesMetadataValue)
  {
    $this->enableGuestAttributesMetadataValue = $enableGuestAttributesMetadataValue;
  }
  
  public function getEnableGuestAttributesMetadataValue()
  {
    return $this->enableGuestAttributesMetadataValue;
  }
  
  public function setEnableOsInventoryMetadataValue($enableOsInventoryMetadataValue)
  {
    $this->enableOsInventoryMetadataValue = $enableOsInventoryMetadataValue;
  }
  
  public function getEnableOsInventoryMetadataValue()
  {
    return $this->enableOsInventoryMetadataValue;
  }
  
  public function setEnableOsconfigMetadataValue($enableOsconfigMetadataValue)
  {
    $this->enableOsconfigMetadataValue = $enableOsconfigMetadataValue;
  }
  
  public function getEnableOsconfigMetadataValue()
  {
    return $this->enableOsconfigMetadataValue;
  }
  
  public function setEnableOsloginMetadataValue($enableOsloginMetadataValue)
  {
    $this->enableOsloginMetadataValue = $enableOsloginMetadataValue;
  }
  
  public function getEnableOsloginMetadataValue()
  {
    return $this->enableOsloginMetadataValue;
  }
  
  public function setSerialPortEnableMetadataValue($serialPortEnableMetadataValue)
  {
    $this->serialPortEnableMetadataValue = $serialPortEnableMetadataValue;
  }
  
  public function getSerialPortEnableMetadataValue()
  {
    return $this->serialPortEnableMetadataValue;
  }
  
  public function setSerialPortLoggingEnableMetadataValue($serialPortLoggingEnableMetadataValue)
  {
    $this->serialPortLoggingEnableMetadataValue = $serialPortLoggingEnableMetadataValue;
  }
  
  public function getSerialPortLoggingEnableMetadataValue()
  {
    return $this->serialPortLoggingEnableMetadataValue;
  }
  
  public function setVmDnsSettingMetadataValue($vmDnsSettingMetadataValue)
  {
    $this->vmDnsSettingMetadataValue = $vmDnsSettingMetadataValue;
  }
  
  public function getVmDnsSettingMetadataValue()
  {
    return $this->vmDnsSettingMetadataValue;
  }
}


class_alias(ResourceStatusEffectiveInstanceMetadata::class, 'Google_Service_Compute_ResourceStatusEffectiveInstanceMetadata');
