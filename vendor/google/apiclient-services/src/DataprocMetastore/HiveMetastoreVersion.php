<?php


namespace Google\Service\DataprocMetastore;

class HiveMetastoreVersion extends \Google\Model
{
  
  public $isDefault;
  
  public $version;

  
  public function setIsDefault($isDefault)
  {
    $this->isDefault = $isDefault;
  }
  
  public function getIsDefault()
  {
    return $this->isDefault;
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


class_alias(HiveMetastoreVersion::class, 'Google_Service_DataprocMetastore_HiveMetastoreVersion');
