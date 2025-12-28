<?php


namespace Google\Service\CloudComposer;

class Line extends \Google\Model
{
  
  public $content;
  
  public $lineNumber;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setLineNumber($lineNumber)
  {
    $this->lineNumber = $lineNumber;
  }
  
  public function getLineNumber()
  {
    return $this->lineNumber;
  }
}


class_alias(Line::class, 'Google_Service_CloudComposer_Line');
