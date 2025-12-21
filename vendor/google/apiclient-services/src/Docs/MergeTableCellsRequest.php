<?php


namespace Google\Service\Docs;

class MergeTableCellsRequest extends \Google\Model
{
  protected $tableRangeType = TableRange::class;
  protected $tableRangeDataType = '';

  
  public function setTableRange(TableRange $tableRange)
  {
    $this->tableRange = $tableRange;
  }
  
  public function getTableRange()
  {
    return $this->tableRange;
  }
}


class_alias(MergeTableCellsRequest::class, 'Google_Service_Docs_MergeTableCellsRequest');
