<?php


namespace Google\Service\Slides;

class TextRun extends \Google\Model
{
  
  public $content;
  protected $styleType = TextStyle::class;
  protected $styleDataType = '';

  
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
}


class_alias(TextRun::class, 'Google_Service_Slides_TextRun');
