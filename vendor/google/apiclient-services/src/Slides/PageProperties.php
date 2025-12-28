<?php


namespace Google\Service\Slides;

class PageProperties extends \Google\Model
{
  protected $colorSchemeType = ColorScheme::class;
  protected $colorSchemeDataType = '';
  protected $pageBackgroundFillType = PageBackgroundFill::class;
  protected $pageBackgroundFillDataType = '';

  
  public function setColorScheme(ColorScheme $colorScheme)
  {
    $this->colorScheme = $colorScheme;
  }
  
  public function getColorScheme()
  {
    return $this->colorScheme;
  }
  
  public function setPageBackgroundFill(PageBackgroundFill $pageBackgroundFill)
  {
    $this->pageBackgroundFill = $pageBackgroundFill;
  }
  
  public function getPageBackgroundFill()
  {
    return $this->pageBackgroundFill;
  }
}


class_alias(PageProperties::class, 'Google_Service_Slides_PageProperties');
