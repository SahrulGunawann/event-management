<?php


namespace Google\Service\DatabaseMigrationService;

class UDTEntity extends \Google\Model
{
  
  public $customFeatures;
  
  public $udtBody;
  
  public $udtSqlCode;

  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
  }
  
  public function setUdtBody($udtBody)
  {
    $this->udtBody = $udtBody;
  }
  
  public function getUdtBody()
  {
    return $this->udtBody;
  }
  
  public function setUdtSqlCode($udtSqlCode)
  {
    $this->udtSqlCode = $udtSqlCode;
  }
  
  public function getUdtSqlCode()
  {
    return $this->udtSqlCode;
  }
}


class_alias(UDTEntity::class, 'Google_Service_DatabaseMigrationService_UDTEntity');
