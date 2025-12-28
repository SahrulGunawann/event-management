<?php


namespace Google\Service\DatabaseMigrationService;

class TableEntity extends \Google\Collection
{
  protected $collection_key = 'triggers';
  protected $columnsType = ColumnEntity::class;
  protected $columnsDataType = 'array';
  
  public $comment;
  protected $constraintsType = ConstraintEntity::class;
  protected $constraintsDataType = 'array';
  
  public $customFeatures;
  protected $indicesType = IndexEntity::class;
  protected $indicesDataType = 'array';
  protected $triggersType = TriggerEntity::class;
  protected $triggersDataType = 'array';

  
  public function setColumns($columns)
  {
    $this->columns = $columns;
  }
  
  public function getColumns()
  {
    return $this->columns;
  }
  
  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  
  public function getComment()
  {
    return $this->comment;
  }
  
  public function setConstraints($constraints)
  {
    $this->constraints = $constraints;
  }
  
  public function getConstraints()
  {
    return $this->constraints;
  }
  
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
  
  public function setTriggers($triggers)
  {
    $this->triggers = $triggers;
  }
  
  public function getTriggers()
  {
    return $this->triggers;
  }
}


class_alias(TableEntity::class, 'Google_Service_DatabaseMigrationService_TableEntity');
