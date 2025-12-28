<?php


namespace Google\Service\Slides;

class WordArt extends \Google\Model
{
  
  public $renderedText;

  
  public function setRenderedText($renderedText)
  {
    $this->renderedText = $renderedText;
  }
  
  public function getRenderedText()
  {
    return $this->renderedText;
  }
}


class_alias(WordArt::class, 'Google_Service_Slides_WordArt');
