<?php


namespace Google\Service\DatabaseMigrationService;

class StoredProcedureEntity extends \Google\Model
{
  
  public $customFeatures;
  
  public $sqlCode;

  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
  }
  
  public function setSqlCode($sqlCode)
  {
    $this->sqlCode = $sqlCode;
  }
  
  public function getSqlCode()
  {
    return $this->sqlCode;
  }
}


class_alias(StoredProcedureEntity::class, 'Google_Service_DatabaseMigrationService_StoredProcedureEntity');
