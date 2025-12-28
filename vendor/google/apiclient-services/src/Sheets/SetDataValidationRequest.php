<?php


namespace Google\Service\Sheets;

class SetDataValidationRequest extends \Google\Model
{
  
  public $filteredRowsIncluded;
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';
  protected $ruleType = DataValidationRule::class;
  protected $ruleDataType = '';

  
  public function setFilteredRowsIncluded($filteredRowsIncluded)
  {
    $this->filteredRowsIncluded = $filteredRowsIncluded;
  }
  
  public function getFilteredRowsIncluded()
  {
    return $this->filteredRowsIncluded;
  }
  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setRule(DataValidationRule $rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
}


class_alias(SetDataValidationRequest::class, 'Google_Service_Sheets_SetDataValidationRequest');
