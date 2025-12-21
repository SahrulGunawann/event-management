<?php


namespace Google\Service\Docs;

class CreateParagraphBulletsRequest extends \Google\Model
{
  
  public const BULLET_PRESET_BULLET_GLYPH_PRESET_UNSPECIFIED = 'BULLET_GLYPH_PRESET_UNSPECIFIED';
  
  public const BULLET_PRESET_BULLET_DISC_CIRCLE_SQUARE = 'BULLET_DISC_CIRCLE_SQUARE';
  
  public const BULLET_PRESET_BULLET_DIAMONDX_ARROW3D_SQUARE = 'BULLET_DIAMONDX_ARROW3D_SQUARE';
  
  public const BULLET_PRESET_BULLET_CHECKBOX = 'BULLET_CHECKBOX';
  
  public const BULLET_PRESET_BULLET_ARROW_DIAMOND_DISC = 'BULLET_ARROW_DIAMOND_DISC';
  
  public const BULLET_PRESET_BULLET_STAR_CIRCLE_SQUARE = 'BULLET_STAR_CIRCLE_SQUARE';
  
  public const BULLET_PRESET_BULLET_ARROW3D_CIRCLE_SQUARE = 'BULLET_ARROW3D_CIRCLE_SQUARE';
  
  public const BULLET_PRESET_BULLET_LEFTTRIANGLE_DIAMOND_DISC = 'BULLET_LEFTTRIANGLE_DIAMOND_DISC';
  
  public const BULLET_PRESET_BULLET_DIAMONDX_HOLLOWDIAMOND_SQUARE = 'BULLET_DIAMONDX_HOLLOWDIAMOND_SQUARE';
  
  public const BULLET_PRESET_BULLET_DIAMOND_CIRCLE_SQUARE = 'BULLET_DIAMOND_CIRCLE_SQUARE';
  
  public const BULLET_PRESET_NUMBERED_DECIMAL_ALPHA_ROMAN = 'NUMBERED_DECIMAL_ALPHA_ROMAN';
  
  public const BULLET_PRESET_NUMBERED_DECIMAL_ALPHA_ROMAN_PARENS = 'NUMBERED_DECIMAL_ALPHA_ROMAN_PARENS';
  
  public const BULLET_PRESET_NUMBERED_DECIMAL_NESTED = 'NUMBERED_DECIMAL_NESTED';
  
  public const BULLET_PRESET_NUMBERED_UPPERALPHA_ALPHA_ROMAN = 'NUMBERED_UPPERALPHA_ALPHA_ROMAN';
  
  public const BULLET_PRESET_NUMBERED_UPPERROMAN_UPPERALPHA_DECIMAL = 'NUMBERED_UPPERROMAN_UPPERALPHA_DECIMAL';
  
  public const BULLET_PRESET_NUMBERED_ZERODECIMAL_ALPHA_ROMAN = 'NUMBERED_ZERODECIMAL_ALPHA_ROMAN';
  
  public $bulletPreset;
  protected $rangeType = Range::class;
  protected $rangeDataType = '';

  
  public function setBulletPreset($bulletPreset)
  {
    $this->bulletPreset = $bulletPreset;
  }
  
  public function getBulletPreset()
  {
    return $this->bulletPreset;
  }
  
  public function setRange(Range $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(CreateParagraphBulletsRequest::class, 'Google_Service_Docs_CreateParagraphBulletsRequest');
