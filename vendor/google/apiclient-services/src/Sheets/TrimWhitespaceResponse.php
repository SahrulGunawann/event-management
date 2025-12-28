<?php


namespace Google\Service\Sheets;

class TrimWhitespaceResponse extends \Google\Model
{
  
  public $cellsChangedCount;

  
  public function setCellsChangedCount($cellsChangedCount)
  {
    $this->cellsChangedCount = $cellsChangedCount;
  }
  
  public function getCellsChangedCount()
  {
    return $this->cellsChangedCount;
  }
}


class_alias(TrimWhitespaceResponse::class, 'Google_Service_Sheets_TrimWhitespaceResponse');
