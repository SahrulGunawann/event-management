<?php


namespace Google\Service\Docs;

class UnmergeTableCellsRequest extends \Google\Model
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


class_alias(UnmergeTableCellsRequest::class, 'Google_Service_Docs_UnmergeTableCellsRequest');
