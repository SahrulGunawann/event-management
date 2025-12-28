<?php


namespace Google\Service\Slides;

class CreateParagraphBulletsRequest extends \Google\Model
{
  
  public const BULLET_PRESET_BULLET_DISC_CIRCLE_SQUARE = 'BULLET_DISC_CIRCLE_SQUARE';
  
  public const BULLET_PRESET_BULLET_DIAMONDX_ARROW3D_SQUARE = 'BULLET_DIAMONDX_ARROW3D_SQUARE';
  
  public const BULLET_PRESET_BULLET_CHECKBOX = 'BULLET_CHECKBOX';
  
  public const BULLET_PRESET_BULLET_ARROW_DIAMOND_DISC = 'BULLET_ARROW_DIAMOND_DISC';
  
  public const BULLET_PRESET_BULLET_STAR_CIRCLE_SQUARE = 'BULLET_STAR_CIRCLE_SQUARE';
  
  public const BULLET_PRESET_BULLET_ARROW3D_CIRCLE_SQUARE = 'BULLET_ARROW3D_CIRCLE_SQUARE';
  
  public const BULLET_PRESET_BULLET_LEFTTRIANGLE_DIAMOND_DISC = 'BULLET_LEFTTRIANGLE_DIAMOND_DISC';
  
  public const BULLET_PRESET_BULLET_DIAMONDX_HOLLOWDIAMOND_SQUARE = 'BULLET_DIAMONDX_HOLLOWDIAMOND_SQUARE';
  
  public const BULLET_PRESET_BULLET_DIAMOND_CIRCLE_SQUARE = 'BULLET_DIAMOND_CIRCLE_SQUARE';
  
  public const BULLET_PRESET_NUMBERED_DIGIT_ALPHA_ROMAN = 'NUMBERED_DIGIT_ALPHA_ROMAN';
  
  public const BULLET_PRESET_NUMBERED_DIGIT_ALPHA_ROMAN_PARENS = 'NUMBERED_DIGIT_ALPHA_ROMAN_PARENS';
  
  public const BULLET_PRESET_NUMBERED_DIGIT_NESTED = 'NUMBERED_DIGIT_NESTED';
  
  public const BULLET_PRESET_NUMBERED_UPPERALPHA_ALPHA_ROMAN = 'NUMBERED_UPPERALPHA_ALPHA_ROMAN';
  
  public const BULLET_PRESET_NUMBERED_UPPERROMAN_UPPERALPHA_DIGIT = 'NUMBERED_UPPERROMAN_UPPERALPHA_DIGIT';
  
  public const BULLET_PRESET_NUMBERED_ZERODIGIT_ALPHA_ROMAN = 'NUMBERED_ZERODIGIT_ALPHA_ROMAN';
  
  public $bulletPreset;
  protected $cellLocationType = TableCellLocation::class;
  protected $cellLocationDataType = '';
  
  public $objectId;
  protected $textRangeType = Range::class;
  protected $textRangeDataType = '';

  
  public function setBulletPreset($bulletPreset)
  {
    $this->bulletPreset = $bulletPreset;
  }
  
  public function getBulletPreset()
  {
    return $this->bulletPreset;
  }
  
  public function setCellLocation(TableCellLocation $cellLocation)
  {
    $this->cellLocation = $cellLocation;
  }
  
  public function getCellLocation()
  {
    return $this->cellLocation;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setTextRange(Range $textRange)
  {
    $this->textRange = $textRange;
  }
  
  public function getTextRange()
  {
    return $this->textRange;
  }
}


class_alias(CreateParagraphBulletsRequest::class, 'Google_Service_Slides_CreateParagraphBulletsRequest');
