<?php


namespace Google\Service\DataprocMetastore;

class AlterTablePropertiesRequest extends \Google\Model
{
  
  public $properties;
  
  public $tableName;
  
  public $updateMask;

  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setTableName($tableName)
  {
    $this->tableName = $tableName;
  }
  
  public function getTableName()
  {
    return $this->tableName;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(AlterTablePropertiesRequest::class, 'Google_Service_DataprocMetastore_AlterTablePropertiesRequest');
