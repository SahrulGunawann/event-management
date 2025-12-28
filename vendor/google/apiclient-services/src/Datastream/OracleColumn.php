<?php


namespace Google\Service\Datastream;

class OracleColumn extends \Google\Model
{
  
  public $column;
  
  public $dataType;
  
  public $encoding;
  
  public $length;
  
  public $nullable;
  
  public $ordinalPosition;
  
  public $precision;
  
  public $primaryKey;
  
  public $scale;

  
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
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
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


class_alias(OracleColumn::class, 'Google_Service_Datastream_OracleColumn');
