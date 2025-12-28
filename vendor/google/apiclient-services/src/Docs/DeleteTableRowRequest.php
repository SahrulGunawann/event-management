<?php


namespace Google\Service\Docs;

class DeleteTableRowRequest extends \Google\Model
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


class_alias(DeleteTableRowRequest::class, 'Google_Service_Docs_DeleteTableRowRequest');
