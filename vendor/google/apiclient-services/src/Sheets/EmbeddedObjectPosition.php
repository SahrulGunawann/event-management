<?php


namespace Google\Service\Sheets;

class EmbeddedObjectPosition extends \Google\Model
{
  
  public $newSheet;
  protected $overlayPositionType = OverlayPosition::class;
  protected $overlayPositionDataType = '';
  
  public $sheetId;

  
  public function setNewSheet($newSheet)
  {
    $this->newSheet = $newSheet;
  }
  
  public function getNewSheet()
  {
    return $this->newSheet;
  }
  
  public function setOverlayPosition(OverlayPosition $overlayPosition)
  {
    $this->overlayPosition = $overlayPosition;
  }
  
  public function getOverlayPosition()
  {
    return $this->overlayPosition;
  }
  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
  }
}


class_alias(EmbeddedObjectPosition::class, 'Google_Service_Sheets_EmbeddedObjectPosition');
