<?php


namespace Google\Service\Slides;

class Line extends \Google\Model
{
  
  public const LINE_CATEGORY_LINE_CATEGORY_UNSPECIFIED = 'LINE_CATEGORY_UNSPECIFIED';
  
  public const LINE_CATEGORY_STRAIGHT = 'STRAIGHT';
  
  public const LINE_CATEGORY_BENT = 'BENT';
  
  public const LINE_CATEGORY_CURVED = 'CURVED';
  
  public const LINE_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const LINE_TYPE_STRAIGHT_CONNECTOR_1 = 'STRAIGHT_CONNECTOR_1';
  
  public const LINE_TYPE_BENT_CONNECTOR_2 = 'BENT_CONNECTOR_2';
  
  public const LINE_TYPE_BENT_CONNECTOR_3 = 'BENT_CONNECTOR_3';
  
  public const LINE_TYPE_BENT_CONNECTOR_4 = 'BENT_CONNECTOR_4';
  
  public const LINE_TYPE_BENT_CONNECTOR_5 = 'BENT_CONNECTOR_5';
  
  public const LINE_TYPE_CURVED_CONNECTOR_2 = 'CURVED_CONNECTOR_2';
  
  public const LINE_TYPE_CURVED_CONNECTOR_3 = 'CURVED_CONNECTOR_3';
  
  public const LINE_TYPE_CURVED_CONNECTOR_4 = 'CURVED_CONNECTOR_4';
  
  public const LINE_TYPE_CURVED_CONNECTOR_5 = 'CURVED_CONNECTOR_5';
  
  public const LINE_TYPE_STRAIGHT_LINE = 'STRAIGHT_LINE';
  
  public $lineCategory;
  protected $linePropertiesType = LineProperties::class;
  protected $linePropertiesDataType = '';
  
  public $lineType;

  
  public function setLineCategory($lineCategory)
  {
    $this->lineCategory = $lineCategory;
  }
  
  public function getLineCategory()
  {
    return $this->lineCategory;
  }
  
  public function setLineProperties(LineProperties $lineProperties)
  {
    $this->lineProperties = $lineProperties;
  }
  
  public function getLineProperties()
  {
    return $this->lineProperties;
  }
  
  public function setLineType($lineType)
  {
    $this->lineType = $lineType;
  }
  
  public function getLineType()
  {
    return $this->lineType;
  }
}


class_alias(Line::class, 'Google_Service_Slides_Line');
