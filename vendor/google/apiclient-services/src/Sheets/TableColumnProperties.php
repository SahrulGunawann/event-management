<?php


namespace Google\Service\Sheets;

class TableColumnProperties extends \Google\Model
{
  
  public const COLUMN_TYPE_COLUMN_TYPE_UNSPECIFIED = 'COLUMN_TYPE_UNSPECIFIED';
  
  public const COLUMN_TYPE_DOUBLE = 'DOUBLE';
  
  public const COLUMN_TYPE_CURRENCY = 'CURRENCY';
  
  public const COLUMN_TYPE_PERCENT = 'PERCENT';
  
  public const COLUMN_TYPE_DATE = 'DATE';
  
  public const COLUMN_TYPE_TIME = 'TIME';
  
  public const COLUMN_TYPE_DATE_TIME = 'DATE_TIME';
  
  public const COLUMN_TYPE_TEXT = 'TEXT';
  
  public const COLUMN_TYPE_BOOLEAN = 'BOOLEAN';
  
  public const COLUMN_TYPE_DROPDOWN = 'DROPDOWN';
  
  public const COLUMN_TYPE_FILES_CHIP = 'FILES_CHIP';
  
  public const COLUMN_TYPE_PEOPLE_CHIP = 'PEOPLE_CHIP';
  
  public const COLUMN_TYPE_FINANCE_CHIP = 'FINANCE_CHIP';
  
  public const COLUMN_TYPE_PLACE_CHIP = 'PLACE_CHIP';
  
  public const COLUMN_TYPE_RATINGS_CHIP = 'RATINGS_CHIP';
  
  public $columnIndex;
  
  public $columnName;
  
  public $columnType;
  protected $dataValidationRuleType = TableColumnDataValidationRule::class;
  protected $dataValidationRuleDataType = '';

  
  public function setColumnIndex($columnIndex)
  {
    $this->columnIndex = $columnIndex;
  }
  
  public function getColumnIndex()
  {
    return $this->columnIndex;
  }
  
  public function setColumnName($columnName)
  {
    $this->columnName = $columnName;
  }
  
  public function getColumnName()
  {
    return $this->columnName;
  }
  
  public function setColumnType($columnType)
  {
    $this->columnType = $columnType;
  }
  
  public function getColumnType()
  {
    return $this->columnType;
  }
  
  public function setDataValidationRule(TableColumnDataValidationRule $dataValidationRule)
  {
    $this->dataValidationRule = $dataValidationRule;
  }
  
  public function getDataValidationRule()
  {
    return $this->dataValidationRule;
  }
}


class_alias(TableColumnProperties::class, 'Google_Service_Sheets_TableColumnProperties');
