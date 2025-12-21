<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV1alphaHiveMetastoreVersion extends \Google\Model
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


class_alias(GoogleCloudMetastoreV1alphaHiveMetastoreVersion::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV1alphaHiveMetastoreVersion');
