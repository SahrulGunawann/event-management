<?php


namespace Google\Service\Slides;

class TableBorderProperties extends \Google\Model
{
  
  public const DASH_STYLE_DASH_STYLE_UNSPECIFIED = 'DASH_STYLE_UNSPECIFIED';
  
  public const DASH_STYLE_SOLID = 'SOLID';
  
  public const DASH_STYLE_DOT = 'DOT';
  
  public const DASH_STYLE_DASH = 'DASH';
  
  public const DASH_STYLE_DASH_DOT = 'DASH_DOT';
  
  public const DASH_STYLE_LONG_DASH = 'LONG_DASH';
  
  public const DASH_STYLE_LONG_DASH_DOT = 'LONG_DASH_DOT';
  
  public $dashStyle;
  protected $tableBorderFillType = TableBorderFill::class;
  protected $tableBorderFillDataType = '';
  protected $weightType = Dimension::class;
  protected $weightDataType = '';

  
  public function setDashStyle($dashStyle)
  {
    $this->dashStyle = $dashStyle;
  }
  
  public function getDashStyle()
  {
    return $this->dashStyle;
  }
  
  public function setTableBorderFill(TableBorderFill $tableBorderFill)
  {
    $this->tableBorderFill = $tableBorderFill;
  }
  
  public function getTableBorderFill()
  {
    return $this->tableBorderFill;
  }
  
  public function setWeight(Dimension $weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(TableBorderProperties::class, 'Google_Service_Slides_TableBorderProperties');
