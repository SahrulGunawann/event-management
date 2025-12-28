<?php


namespace Google\Service\Docs;

class DeleteTableColumnRequest extends \Google\Model
{
  protected $tableCellLocationType = TableCellLocation::class;
  protected $tableCellLocationDataType = '';

  
  public function setTableCellLocation(TableCellLocation $tableCellLocation)
  {
    $this->tableCellLocation = $tableCellLocation;
  }
  
  public function getTableCellLocation()
  {
    return $this->tableCellLocation;
  }
}


class_alias(DeleteTableColumnRequest::class, 'Google_Service_Docs_DeleteTableColumnRequest');
