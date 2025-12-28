<?php


namespace Google\Service\Sheets;

class TableColumnDataValidationRule extends \Google\Model
{
  protected $conditionType = BooleanCondition::class;
  protected $conditionDataType = '';

  
  public function setCondition(BooleanCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
}


class_alias(TableColumnDataValidationRule::class, 'Google_Service_Sheets_TableColumnDataValidationRule');
