<?php


namespace Google\Service\CloudNaturalLanguage;

class TextSpan extends \Google\Model
{
  
  public $beginOffset;
  
  public $content;

  
  public function setBeginOffset($beginOffset)
  {
    $this->beginOffset = $beginOffset;
  }
  
  public function getBeginOffset()
  {
    return $this->beginOffset;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
}


class_alias(TextSpan::class, 'Google_Service_CloudNaturalLanguage_TextSpan');
