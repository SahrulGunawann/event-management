<?php


namespace Google\Service\Docs;

class UpdateTextStyleRequest extends \Google\Model
{
  
  public $fields;
  protected $rangeType = Range::class;
  protected $rangeDataType = '';
  protected $textStyleType = TextStyle::class;
  protected $textStyleDataType = '';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setRange(Range $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setTextStyle(TextStyle $textStyle)
  {
    $this->textStyle = $textStyle;
  }
  
  public function getTextStyle()
  {
    return $this->textStyle;
  }
}


class_alias(UpdateTextStyleRequest::class, 'Google_Service_Docs_UpdateTextStyleRequest');
