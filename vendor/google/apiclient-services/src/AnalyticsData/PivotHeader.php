<?php


namespace Google\Service\AnalyticsData;

class PivotHeader extends \Google\Collection
{
  protected $collection_key = 'pivotDimensionHeaders';
  protected $pivotDimensionHeadersType = PivotDimensionHeader::class;
  protected $pivotDimensionHeadersDataType = 'array';
  
  public $rowCount;

  
  public function setPivotDimensionHeaders($pivotDimensionHeaders)
  {
    $this->pivotDimensionHeaders = $pivotDimensionHeaders;
  }
  
  public function getPivotDimensionHeaders()
  {
    return $this->pivotDimensionHeaders;
  }
  
  public function setRowCount($rowCount)
  {
    $this->rowCount = $rowCount;
  }
  
  public function getRowCount()
  {
    return $this->rowCount;
  }
}


class_alias(PivotHeader::class, 'Google_Service_AnalyticsData_PivotHeader');
