<?php


namespace Google\Service\Sheets;

class SpreadsheetTheme extends \Google\Collection
{
  protected $collection_key = 'themeColors';
  
  public $primaryFontFamily;
  protected $themeColorsType = ThemeColorPair::class;
  protected $themeColorsDataType = 'array';

  
  public function setPrimaryFontFamily($primaryFontFamily)
  {
    $this->primaryFontFamily = $primaryFontFamily;
  }
  
  public function getPrimaryFontFamily()
  {
    return $this->primaryFontFamily;
  }
  
  public function setThemeColors($themeColors)
  {
    $this->themeColors = $themeColors;
  }
  
  public function getThemeColors()
  {
    return $this->themeColors;
  }
}


class_alias(SpreadsheetTheme::class, 'Google_Service_Sheets_SpreadsheetTheme');
