<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1TextParagraph extends \Google\Model
{
  
  public const TEXT_SYNTAX_TEXT_SYNTAX_UNSPECIFIED = 'TEXT_SYNTAX_UNSPECIFIED';
  
  public const TEXT_SYNTAX_HTML = 'HTML';
  
  public const TEXT_SYNTAX_MARKDOWN = 'MARKDOWN';
  
  public $maxLines;
  
  public $text;
  
  public $textSyntax;

  
  public function setMaxLines($maxLines)
  {
    $this->maxLines = $maxLines;
  }
  
  public function getMaxLines()
  {
    return $this->maxLines;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setTextSyntax($textSyntax)
  {
    $this->textSyntax = $textSyntax;
  }
  
  public function getTextSyntax()
  {
    return $this->textSyntax;
  }
}


class_alias(GoogleAppsCardV1TextParagraph::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1TextParagraph');
