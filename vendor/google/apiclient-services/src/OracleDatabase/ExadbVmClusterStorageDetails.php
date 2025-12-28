<?php


namespace Google\Service\OracleDatabase;

class ExadbVmClusterStorageDetails extends \Google\Model
{
  
  public $sizeInGbsPerNode;

  
  public function setSizeInGbsPerNode($sizeInGbsPerNode)
  {
    $this->sizeInGbsPerNode = $sizeInGbsPerNode;
  }
  
  public function getSizeInGbsPerNode()
  {
    return $this->sizeInGbsPerNode;
  }
}


class_alias(ExadbVmClusterStorageDetails::class, 'Google_Service_OracleDatabase_ExadbVmClusterStorageDetails');
