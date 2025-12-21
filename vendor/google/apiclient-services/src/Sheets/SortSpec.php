<?php


namespace Google\Service\Sheets;

class SortSpec extends \Google\Model
{
  
  public const SORT_ORDER_SORT_ORDER_UNSPECIFIED = 'SORT_ORDER_UNSPECIFIED';
  
  public const SORT_ORDER_ASCENDING = 'ASCENDING';
  
  public const SORT_ORDER_DESCENDING = 'DESCENDING';
  protected $backgroundColorType = Color::class;
  protected $backgroundColorDataType = '';
  protected $backgroundColorStyleType = ColorStyle::class;
  protected $backgroundColorStyleDataType = '';
  protected $dataSourceColumnReferenceType = DataSourceColumnReference::class;
  protected $dataSourceColumnReferenceDataType = '';
  
  public $dimensionIndex;
  protected $foregroundColorType = Color::class;
  protected $foregroundColorDataType = '';
  protected $foregroundColorStyleType = ColorStyle::class;
  protected $foregroundColorStyleDataType = '';
  
  public $sortOrder;

  
  public function setBackgroundColor(Color $backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
  }
  
  public function setBackgroundColorStyle(ColorStyle $backgroundColorStyle)
  {
    $this->backgroundColorStyle = $backgroundColorStyle;
  }
  
  public function getBackgroundColorStyle()
  {
    return $this->backgroundColorStyle;
  }
  
  public function setDataSourceColumnReference(DataSourceColumnReference $dataSourceColumnReference)
  {
    $this->dataSourceColumnReference = $dataSourceColumnReference;
  }
  
  public function getDataSourceColumnReference()
  {
    return $this->dataSourceColumnReference;
  }
  
  public function setDimensionIndex($dimensionIndex)
  {
    $this->dimensionIndex = $dimensionIndex;
  }
  
  public function getDimensionIndex()
  {
    return $this->dimensionIndex;
  }
  
  public function setForegroundColor(Color $foregroundColor)
  {
    $this->foregroundColor = $foregroundColor;
  }
  
  public function getForegroundColor()
  {
    return $this->foregroundColor;
  }
  
  public function setForegroundColorStyle(ColorStyle $foregroundColorStyle)
  {
    $this->foregroundColorStyle = $foregroundColorStyle;
  }
  
  public function getForegroundColorStyle()
  {
    return $this->foregroundColorStyle;
  }
  
  public function setSortOrder($sortOrder)
  {
    $this->sortOrder = $sortOrder;
  }
  
  public function getSortOrder()
  {
    return $this->sortOrder;
  }
}


class_alias(SortSpec::class, 'Google_Service_Sheets_SortSpec');
