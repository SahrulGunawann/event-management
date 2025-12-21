<?php


namespace Google\Service\Sheets;

class DeleteDuplicatesRequest extends \Google\Collection
{
  protected $collection_key = 'comparisonColumns';
  protected $comparisonColumnsType = DimensionRange::class;
  protected $comparisonColumnsDataType = 'array';
  protected $rangeType = GridRange::class;
  protected $rangeDataType = '';

  
  public function setComparisonColumns($comparisonColumns)
  {
    $this->comparisonColumns = $comparisonColumns;
  }
  
  public function getComparisonColumns()
  {
    return $this->comparisonColumns;
  }
  
  public function setRange(GridRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(DeleteDuplicatesRequest::class, 'Google_Service_Sheets_DeleteDuplicatesRequest');
