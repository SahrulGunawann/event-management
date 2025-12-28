<?php


namespace Google\Service\Doubleclicksearch;

class ReportRequestOrderBy extends \Google\Model
{
  protected $columnType = ReportApiColumnSpec::class;
  protected $columnDataType = '';
  
  public $sortOrder;

  
  public function setColumn(ReportApiColumnSpec $column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setSortOrder($sortOrder)
  {
    $this->sortOrder = $sortOrder;
  }
  
  public function getSortOrder()
  {
    return $this->sortOrder;
  }
}


class_alias(ReportRequestOrderBy::class, 'Google_Service_Doubleclicksearch_ReportRequestOrderBy');
