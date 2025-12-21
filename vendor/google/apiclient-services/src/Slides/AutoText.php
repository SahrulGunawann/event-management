<?php


namespace Google\Service\Slides;

class AutoText extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_SLIDE_NUMBER = 'SLIDE_NUMBER';
  
  public $content;
  protected $styleType = TextStyle::class;
  protected $styleDataType = '';
  
  public $type;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setStyle(TextStyle $style)
  {
    $this->style = $style;
  }
  
  public function getStyle()
  {
    return $this->style;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AutoText::class, 'Google_Service_Slides_AutoText');
