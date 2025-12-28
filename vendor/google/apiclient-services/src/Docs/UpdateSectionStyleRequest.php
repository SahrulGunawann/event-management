<?php


namespace Google\Service\Docs;

class UpdateSectionStyleRequest extends \Google\Model
{
  
  public $fields;
  protected $rangeType = Range::class;
  protected $rangeDataType = '';
  protected $sectionStyleType = SectionStyle::class;
  protected $sectionStyleDataType = '';

  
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
  
  public function setSectionStyle(SectionStyle $sectionStyle)
  {
    $this->sectionStyle = $sectionStyle;
  }
  
  public function getSectionStyle()
  {
    return $this->sectionStyle;
  }
}


class_alias(UpdateSectionStyleRequest::class, 'Google_Service_Docs_UpdateSectionStyleRequest');
