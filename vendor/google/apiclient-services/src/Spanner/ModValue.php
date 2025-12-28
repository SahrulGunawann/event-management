<?php


namespace Google\Service\Spanner;

class ModValue extends \Google\Model
{
  
  public $columnMetadataIndex;
  
  public $value;

  
  public function setColumnMetadataIndex($columnMetadataIndex)
  {
    $this->columnMetadataIndex = $columnMetadataIndex;
  }
  
  public function getColumnMetadataIndex()
  {
    return $this->columnMetadataIndex;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(ModValue::class, 'Google_Service_Spanner_ModValue');
