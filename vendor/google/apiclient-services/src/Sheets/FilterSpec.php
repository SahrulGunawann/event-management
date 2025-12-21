<?php


namespace Google\Service\Sheets;

class FilterSpec extends \Google\Model
{
  
  public $columnIndex;
  protected $dataSourceColumnReferenceType = DataSourceColumnReference::class;
  protected $dataSourceColumnReferenceDataType = '';
  protected $filterCriteriaType = FilterCriteria::class;
  protected $filterCriteriaDataType = '';

  
  public function setColumnIndex($columnIndex)
  {
    $this->columnIndex = $columnIndex;
  }
  
  public function getColumnIndex()
  {
    return $this->columnIndex;
  }
  
  public function setDataSourceColumnReference(DataSourceColumnReference $dataSourceColumnReference)
  {
    $this->dataSourceColumnReference = $dataSourceColumnReference;
  }
  
  public function getDataSourceColumnReference()
  {
    return $this->dataSourceColumnReference;
  }
  
  public function setFilterCriteria(FilterCriteria $filterCriteria)
  {
    $this->filterCriteria = $filterCriteria;
  }
  
  public function getFilterCriteria()
  {
    return $this->filterCriteria;
  }
}


class_alias(FilterSpec::class, 'Google_Service_Sheets_FilterSpec');
