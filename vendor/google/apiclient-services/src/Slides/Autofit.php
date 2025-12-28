<?php


namespace Google\Service\Slides;

class Autofit extends \Google\Model
{
  
  public const AUTOFIT_TYPE_AUTOFIT_TYPE_UNSPECIFIED = 'AUTOFIT_TYPE_UNSPECIFIED';
  
  public const AUTOFIT_TYPE_NONE = 'NONE';
  
  public const AUTOFIT_TYPE_TEXT_AUTOFIT = 'TEXT_AUTOFIT';
  
  public const AUTOFIT_TYPE_SHAPE_AUTOFIT = 'SHAPE_AUTOFIT';
  
  public $autofitType;
  
  public $fontScale;
  
  public $lineSpacingReduction;

  
  public function setAutofitType($autofitType)
  {
    $this->autofitType = $autofitType;
  }
  
  public function getAutofitType()
  {
    return $this->autofitType;
  }
  
  public function setFontScale($fontScale)
  {
    $this->fontScale = $fontScale;
  }
  
  public function getFontScale()
  {
    return $this->fontScale;
  }
  
  public function setLineSpacingReduction($lineSpacingReduction)
  {
    $this->lineSpacingReduction = $lineSpacingReduction;
  }
  
  public function getLineSpacingReduction()
  {
    return $this->lineSpacingReduction;
  }
}


class_alias(Autofit::class, 'Google_Service_Slides_Autofit');
