<?php


namespace Google\Service\Slides;

class MergeTableCellsRequest extends \Google\Model
{
  
  public $objectId;
  protected $tableRangeType = TableRange::class;
  protected $tableRangeDataType = '';

  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setTableRange(TableRange $tableRange)
  {
    $this->tableRange = $tableRange;
  }
  
  public function getTableRange()
  {
    return $this->tableRange;
  }
}


class_alias(MergeTableCellsRequest::class, 'Google_Service_Slides_MergeTableCellsRequest');
