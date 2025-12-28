<?php


namespace Google\Service\Sheets;

class OverlayPosition extends \Google\Model
{
  protected $anchorCellType = GridCoordinate::class;
  protected $anchorCellDataType = '';
  
  public $heightPixels;
  
  public $offsetXPixels;
  
  public $offsetYPixels;
  
  public $widthPixels;

  
  public function setAnchorCell(GridCoordinate $anchorCell)
  {
    $this->anchorCell = $anchorCell;
  }
  
  public function getAnchorCell()
  {
    return $this->anchorCell;
  }
  
  public function setHeightPixels($heightPixels)
  {
    $this->heightPixels = $heightPixels;
  }
  
  public function getHeightPixels()
  {
    return $this->heightPixels;
  }
  
  public function setOffsetXPixels($offsetXPixels)
  {
    $this->offsetXPixels = $offsetXPixels;
  }
  
  public function getOffsetXPixels()
  {
    return $this->offsetXPixels;
  }
  
  public function setOffsetYPixels($offsetYPixels)
  {
    $this->offsetYPixels = $offsetYPixels;
  }
  
  public function getOffsetYPixels()
  {
    return $this->offsetYPixels;
  }
  
  public function setWidthPixels($widthPixels)
  {
    $this->widthPixels = $widthPixels;
  }
  
  public function getWidthPixels()
  {
    return $this->widthPixels;
  }
}


class_alias(OverlayPosition::class, 'Google_Service_Sheets_OverlayPosition');
