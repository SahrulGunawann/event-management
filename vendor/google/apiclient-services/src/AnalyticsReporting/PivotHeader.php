<?php


namespace Google\Service\AnalyticsReporting;

class PivotHeader extends \Google\Collection
{
  protected $collection_key = 'pivotHeaderEntries';
  protected $pivotHeaderEntriesType = PivotHeaderEntry::class;
  protected $pivotHeaderEntriesDataType = 'array';
  
  public $totalPivotGroupsCount;

  
  public function setPivotHeaderEntries($pivotHeaderEntries)
  {
    $this->pivotHeaderEntries = $pivotHeaderEntries;
  }
  
  public function getPivotHeaderEntries()
  {
    return $this->pivotHeaderEntries;
  }
  
  public function setTotalPivotGroupsCount($totalPivotGroupsCount)
  {
    $this->totalPivotGroupsCount = $totalPivotGroupsCount;
  }
  
  public function getTotalPivotGroupsCount()
  {
    return $this->totalPivotGroupsCount;
  }
}


class_alias(PivotHeader::class, 'Google_Service_AnalyticsReporting_PivotHeader');
