<?php


namespace Google\Service\Spanner;

class ColumnMetadata extends \Google\Model
{
  
  public $isPrimaryKey;
  
  public $name;
  
  public $ordinalPosition;
  protected $typeType = Type::class;
  protected $typeDataType = '';

  
  public function setIsPrimaryKey($isPrimaryKey)
  {
    $this->isPrimaryKey = $isPrimaryKey;
  }
  
  public function getIsPrimaryKey()
  {
    return $this->isPrimaryKey;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrdinalPosition($ordinalPosition)
  {
    $this->ordinalPosition = $ordinalPosition;
  }
  
  public function getOrdinalPosition()
  {
    return $this->ordinalPosition;
  }
  
  public function setType(Type $type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ColumnMetadata::class, 'Google_Service_Spanner_ColumnMetadata');
