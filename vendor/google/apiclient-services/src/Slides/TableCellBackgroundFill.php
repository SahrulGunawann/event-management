<?php


namespace Google\Service\Slides;

class TableCellBackgroundFill extends \Google\Model
{
  
  public const PROPERTY_STATE_RENDERED = 'RENDERED';
  
  public const PROPERTY_STATE_NOT_RENDERED = 'NOT_RENDERED';
  
  public const PROPERTY_STATE_INHERIT = 'INHERIT';
  
  public $propertyState;
  protected $solidFillType = SolidFill::class;
  protected $solidFillDataType = '';

  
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
}


class_alias(TableCellBackgroundFill::class, 'Google_Service_Slides_TableCellBackgroundFill');
