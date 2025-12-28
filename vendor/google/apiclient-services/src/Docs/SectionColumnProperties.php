<?php


namespace Google\Service\Docs;

class SectionColumnProperties extends \Google\Model
{
  protected $paddingEndType = Dimension::class;
  protected $paddingEndDataType = '';
  protected $widthType = Dimension::class;
  protected $widthDataType = '';

  
  public function setPaddingEnd(Dimension $paddingEnd)
  {
    $this->paddingEnd = $paddingEnd;
  }
  
  public function getPaddingEnd()
  {
    return $this->paddingEnd;
  }
  
  public function setWidth(Dimension $width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(SectionColumnProperties::class, 'Google_Service_Docs_SectionColumnProperties');
