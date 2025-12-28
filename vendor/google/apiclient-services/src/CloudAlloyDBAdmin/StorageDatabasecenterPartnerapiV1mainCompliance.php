<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterPartnerapiV1mainCompliance extends \Google\Model
{
  
  public $standard;
  
  public $version;

  
  public function setStandard($standard)
  {
    $this->standard = $standard;
  }
  
  public function getStandard()
  {
    return $this->standard;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(StorageDatabasecenterPartnerapiV1mainCompliance::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterPartnerapiV1mainCompliance');
