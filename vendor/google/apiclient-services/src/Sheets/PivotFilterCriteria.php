<?php


namespace Google\Service\Sheets;

class PivotFilterCriteria extends \Google\Collection
{
  protected $collection_key = 'visibleValues';
  protected $conditionType = BooleanCondition::class;
  protected $conditionDataType = '';
  
  public $visibleByDefault;
  
  public $visibleValues;

  
  public function setCondition(BooleanCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setVisibleByDefault($visibleByDefault)
  {
    $this->visibleByDefault = $visibleByDefault;
  }
  
  public function getVisibleByDefault()
  {
    return $this->visibleByDefault;
  }
  
  public function setVisibleValues($visibleValues)
  {
    $this->visibleValues = $visibleValues;
  }
  
  public function getVisibleValues()
  {
    return $this->visibleValues;
  }
}


class_alias(PivotFilterCriteria::class, 'Google_Service_Sheets_PivotFilterCriteria');
