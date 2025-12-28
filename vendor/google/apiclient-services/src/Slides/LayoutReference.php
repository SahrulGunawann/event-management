<?php


namespace Google\Service\Slides;

class LayoutReference extends \Google\Model
{
  
  public const PREDEFINED_LAYOUT_PREDEFINED_LAYOUT_UNSPECIFIED = 'PREDEFINED_LAYOUT_UNSPECIFIED';
  
  public const PREDEFINED_LAYOUT_BLANK = 'BLANK';
  
  public const PREDEFINED_LAYOUT_CAPTION_ONLY = 'CAPTION_ONLY';
  
  public const PREDEFINED_LAYOUT_TITLE = 'TITLE';
  
  public const PREDEFINED_LAYOUT_TITLE_AND_BODY = 'TITLE_AND_BODY';
  
  public const PREDEFINED_LAYOUT_TITLE_AND_TWO_COLUMNS = 'TITLE_AND_TWO_COLUMNS';
  
  public const PREDEFINED_LAYOUT_TITLE_ONLY = 'TITLE_ONLY';
  
  public const PREDEFINED_LAYOUT_SECTION_HEADER = 'SECTION_HEADER';
  
  public const PREDEFINED_LAYOUT_SECTION_TITLE_AND_DESCRIPTION = 'SECTION_TITLE_AND_DESCRIPTION';
  
  public const PREDEFINED_LAYOUT_ONE_COLUMN_TEXT = 'ONE_COLUMN_TEXT';
  
  public const PREDEFINED_LAYOUT_MAIN_POINT = 'MAIN_POINT';
  
  public const PREDEFINED_LAYOUT_BIG_NUMBER = 'BIG_NUMBER';
  
  public $layoutId;
  
  public $predefinedLayout;

  
  public function setLayoutId($layoutId)
  {
    $this->layoutId = $layoutId;
  }
  
  public function getLayoutId()
  {
    return $this->layoutId;
  }
  
  public function setPredefinedLayout($predefinedLayout)
  {
    $this->predefinedLayout = $predefinedLayout;
  }
  
  public function getPredefinedLayout()
  {
    return $this->predefinedLayout;
  }
}


class_alias(LayoutReference::class, 'Google_Service_Slides_LayoutReference');
