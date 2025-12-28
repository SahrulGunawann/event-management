<?php


namespace Google\Service\DatabaseMigrationService;

class MaterializedViewEntity extends \Google\Collection
{
  protected $collection_key = 'indices';
  
  public $customFeatures;
  protected $indicesType = IndexEntity::class;
  protected $indicesDataType = 'array';
  
  public $sqlCode;

  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
  }
  
  public function setIndices($indices)
  {
    $this->indices = $indices;
  }
  
  public function getIndices()
  {
    return $this->indices;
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


class_alias(MaterializedViewEntity::class, 'Google_Service_DatabaseMigrationService_MaterializedViewEntity');
