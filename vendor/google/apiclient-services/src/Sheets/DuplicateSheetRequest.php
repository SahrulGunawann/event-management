<?php


namespace Google\Service\Sheets;

class DuplicateSheetRequest extends \Google\Model
{
  
  public $insertSheetIndex;
  
  public $newSheetId;
  
  public $newSheetName;
  
  public $sourceSheetId;

  
  public function setInsertSheetIndex($insertSheetIndex)
  {
    $this->insertSheetIndex = $insertSheetIndex;
  }
  
  public function getInsertSheetIndex()
  {
    return $this->insertSheetIndex;
  }
  
  public function setNewSheetId($newSheetId)
  {
    $this->newSheetId = $newSheetId;
  }
  
  public function getNewSheetId()
  {
    return $this->newSheetId;
  }
  
  public function setNewSheetName($newSheetName)
  {
    $this->newSheetName = $newSheetName;
  }
  
  public function getNewSheetName()
  {
    return $this->newSheetName;
  }
  
  public function setSourceSheetId($sourceSheetId)
  {
    $this->sourceSheetId = $sourceSheetId;
  }
  
  public function getSourceSheetId()
  {
    return $this->sourceSheetId;
  }
}


class_alias(DuplicateSheetRequest::class, 'Google_Service_Sheets_DuplicateSheetRequest');
