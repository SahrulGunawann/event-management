<?php


namespace Google\Service\Sheets;

class BooleanRule extends \Google\Model
{
  protected $conditionType = BooleanCondition::class;
  protected $conditionDataType = '';
  protected $formatType = CellFormat::class;
  protected $formatDataType = '';

  
  public function setCondition(BooleanCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setFormat(CellFormat $format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
}


class_alias(BooleanRule::class, 'Google_Service_Sheets_BooleanRule');
