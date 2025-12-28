<?php


namespace Google\Service\Sheets;

class SheetProperties extends \Google\Model
{
  
  public const SHEET_TYPE_SHEET_TYPE_UNSPECIFIED = 'SHEET_TYPE_UNSPECIFIED';
  
  public const SHEET_TYPE_GRID = 'GRID';
  
  public const SHEET_TYPE_OBJECT = 'OBJECT';
  
  public const SHEET_TYPE_DATA_SOURCE = 'DATA_SOURCE';
  protected $dataSourceSheetPropertiesType = DataSourceSheetProperties::class;
  protected $dataSourceSheetPropertiesDataType = '';
  protected $gridPropertiesType = GridProperties::class;
  protected $gridPropertiesDataType = '';
  
  public $hidden;
  
  public $index;
  
  public $rightToLeft;
  
  public $sheetId;
  
  public $sheetType;
  protected $tabColorType = Color::class;
  protected $tabColorDataType = '';
  protected $tabColorStyleType = ColorStyle::class;
  protected $tabColorStyleDataType = '';
  
  public $title;

  
  public function setDataSourceSheetProperties(DataSourceSheetProperties $dataSourceSheetProperties)
  {
    $this->dataSourceSheetProperties = $dataSourceSheetProperties;
  }
  
  public function getDataSourceSheetProperties()
  {
    return $this->dataSourceSheetProperties;
  }
  
  public function setGridProperties(GridProperties $gridProperties)
  {
    $this->gridProperties = $gridProperties;
  }
  
  public function getGridProperties()
  {
    return $this->gridProperties;
  }
  
  public function setHidden($hidden)
  {
    $this->hidden = $hidden;
  }
  
  public function getHidden()
  {
    return $this->hidden;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setRightToLeft($rightToLeft)
  {
    $this->rightToLeft = $rightToLeft;
  }
  
  public function getRightToLeft()
  {
    return $this->rightToLeft;
  }
  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
  }
  
  public function setSheetType($sheetType)
  {
    $this->sheetType = $sheetType;
  }
  
  public function getSheetType()
  {
    return $this->sheetType;
  }
  
  public function setTabColor(Color $tabColor)
  {
    $this->tabColor = $tabColor;
  }
  
  public function getTabColor()
  {
    return $this->tabColor;
  }
  
  public function setTabColorStyle(ColorStyle $tabColorStyle)
  {
    $this->tabColorStyle = $tabColorStyle;
  }
  
  public function getTabColorStyle()
  {
    return $this->tabColorStyle;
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


class_alias(SheetProperties::class, 'Google_Service_Sheets_SheetProperties');
