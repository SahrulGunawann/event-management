<?php


namespace Google\Service\Docs;

class UpdateParagraphStyleRequest extends \Google\Model
{
  
  public $fields;
  protected $paragraphStyleType = ParagraphStyle::class;
  protected $paragraphStyleDataType = '';
  protected $rangeType = Range::class;
  protected $rangeDataType = '';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setParagraphStyle(ParagraphStyle $paragraphStyle)
  {
    $this->paragraphStyle = $paragraphStyle;
  }
  
  public function getParagraphStyle()
  {
    return $this->paragraphStyle;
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


class_alias(UpdateParagraphStyleRequest::class, 'Google_Service_Docs_UpdateParagraphStyleRequest');
