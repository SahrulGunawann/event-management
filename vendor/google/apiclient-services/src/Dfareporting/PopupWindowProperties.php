<?php


namespace Google\Service\Dfareporting;

class PopupWindowProperties extends \Google\Model
{
  
  public const POSITION_TYPE_CENTER = 'CENTER';
  
  public const POSITION_TYPE_COORDINATES = 'COORDINATES';
  protected $dimensionType = Size::class;
  protected $dimensionDataType = '';
  protected $offsetType = OffsetPosition::class;
  protected $offsetDataType = '';
  
  public $positionType;
  
  public $showAddressBar;
  
  public $showMenuBar;
  
  public $showScrollBar;
  
  public $showStatusBar;
  
  public $showToolBar;
  
  public $title;

  
  public function setDimension(Size $dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setOffset(OffsetPosition $offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
  
  public function setPositionType($positionType)
  {
    $this->positionType = $positionType;
  }
  
  public function getPositionType()
  {
    return $this->positionType;
  }
  
  public function setShowAddressBar($showAddressBar)
  {
    $this->showAddressBar = $showAddressBar;
  }
  
  public function getShowAddressBar()
  {
    return $this->showAddressBar;
  }
  
  public function setShowMenuBar($showMenuBar)
  {
    $this->showMenuBar = $showMenuBar;
  }
  
  public function getShowMenuBar()
  {
    return $this->showMenuBar;
  }
  
  public function setShowScrollBar($showScrollBar)
  {
    $this->showScrollBar = $showScrollBar;
  }
  
  public function getShowScrollBar()
  {
    return $this->showScrollBar;
  }
  
  public function setShowStatusBar($showStatusBar)
  {
    $this->showStatusBar = $showStatusBar;
  }
  
  public function getShowStatusBar()
  {
    return $this->showStatusBar;
  }
  
  public function setShowToolBar($showToolBar)
  {
    $this->showToolBar = $showToolBar;
  }
  
  public function getShowToolBar()
  {
    return $this->showToolBar;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(PopupWindowProperties::class, 'Google_Service_Dfareporting_PopupWindowProperties');
