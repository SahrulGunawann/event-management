<?php


namespace Google\Service\AndroidProvisioningPartner;

class DeviceMetadata extends \Google\Model
{
  
  public $entries;

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(DeviceMetadata::class, 'Google_Service_AndroidProvisioningPartner_DeviceMetadata');
