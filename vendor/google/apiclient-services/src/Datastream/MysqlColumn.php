<?php


namespace Google\Service\Datastream;

class MysqlColumn extends \Google\Model
{
  
  public $collation;
  
  public $column;
  
  public $dataType;
  
  public $length;
  
  public $nullable;
  
  public $ordinalPosition;
  
  public $precision;
  
  public $primaryKey;
  
  public $scale;

  
  public function setCollation($collation)
  {
    $this->collation = $collation;
  }
  
  public function getCollation()
  {
    return $this->collation;
  }
  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setLength($length)
  {
    $this->length = $length;
  }
  
  public function getLength()
  {
    return $this->length;
  }
  
  public function setNullable($nullable)
  {
    $this->nullable = $nullable;
  }
  
  public function getNullable()
  {
    return $this->nullable;
  }
  
  public function setOrdinalPosition($ordinalPosition)
  {
    $this->ordinalPosition = $ordinalPosition;
  }
  
  public function getOrdinalPosition()
  {
    return $this->ordinalPosition;
  }
  
  public function setPrecision($precision)
  {
    $this->precision = $precision;
  }
  
  public function getPrecision()
  {
    return $this->precision;
  }
  
  public function setPrimaryKey($primaryKey)
  {
    $this->primaryKey = $primaryKey;
  }
  
  public function getPrimaryKey()
  {
    return $this->primaryKey;
  }
  
  public function setScale($scale)
  {
    $this->scale = $scale;
  }
  
  public function getScale()
  {
    return $this->scale;
  }
}


class_alias(MysqlColumn::class, 'Google_Service_Datastream_MysqlColumn');
