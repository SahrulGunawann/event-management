<?php


namespace Google\Service\Sheets;

class PivotFilterSpec extends \Google\Model
{
  
  public $columnOffsetIndex;
  protected $dataSourceColumnReferenceType = DataSourceColumnReference::class;
  protected $dataSourceColumnReferenceDataType = '';
  protected $filterCriteriaType = PivotFilterCriteria::class;
  protected $filterCriteriaDataType = '';

  
  public function setColumnOffsetIndex($columnOffsetIndex)
  {
    $this->columnOffsetIndex = $columnOffsetIndex;
  }
  
  public function getColumnOffsetIndex()
  {
    return $this->columnOffsetIndex;
  }
  
  public function setDataSourceColumnReference(DataSourceColumnReference $dataSourceColumnReference)
  {
    $this->dataSourceColumnReference = $dataSourceColumnReference;
  }
  
  public function getDataSourceColumnReference()
  {
    return $this->dataSourceColumnReference;
  }
  
  public function setFilterCriteria(PivotFilterCriteria $filterCriteria)
  {
    $this->filterCriteria = $filterCriteria;
  }
  
  public function getFilterCriteria()
  {
    return $this->filterCriteria;
  }
}


class_alias(PivotFilterSpec::class, 'Google_Service_Sheets_PivotFilterSpec');
