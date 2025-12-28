<?php


namespace Google\Service\Slides;

class PageBackgroundFill extends \Google\Model
{
  
  public const PROPERTY_STATE_RENDERED = 'RENDERED';
  
  public const PROPERTY_STATE_NOT_RENDERED = 'NOT_RENDERED';
  
  public const PROPERTY_STATE_INHERIT = 'INHERIT';
  
  public $propertyState;
  protected $solidFillType = SolidFill::class;
  protected $solidFillDataType = '';
  protected $stretchedPictureFillType = StretchedPictureFill::class;
  protected $stretchedPictureFillDataType = '';

  
  public function setPropertyState($propertyState)
  {
    $this->propertyState = $propertyState;
  }
  
  public function getPropertyState()
  {
    return $this->propertyState;
  }
  
  public function setSolidFill(SolidFill $solidFill)
  {
    $this->solidFill = $solidFill;
  }
  
  public function getSolidFill()
  {
    return $this->solidFill;
  }
  
  public function setStretchedPictureFill(StretchedPictureFill $stretchedPictureFill)
  {
    $this->stretchedPictureFill = $stretchedPictureFill;
  }
  
  public function getStretchedPictureFill()
  {
    return $this->stretchedPictureFill;
  }
}


class_alias(PageBackgroundFill::class, 'Google_Service_Slides_PageBackgroundFill');
