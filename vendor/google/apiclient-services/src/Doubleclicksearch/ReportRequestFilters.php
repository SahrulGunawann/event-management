<?php


namespace Google\Service\Doubleclicksearch;

class ReportRequestFilters extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $columnType = ReportApiColumnSpec::class;
  protected $columnDataType = '';
  
  public $operator;
  
  public $values;

  
  public function setColumn(ReportApiColumnSpec $column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setOperator($operator)
  {
    $this->operator = $operator;
  }
  
  public function getOperator()
  {
    return $this->operator;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(ReportRequestFilters::class, 'Google_Service_Doubleclicksearch_ReportRequestFilters');
