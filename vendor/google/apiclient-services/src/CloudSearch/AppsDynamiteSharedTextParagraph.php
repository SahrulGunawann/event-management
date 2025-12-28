<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedTextParagraph extends \Google\Model
{
  
  public $text;

  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(AppsDynamiteSharedTextParagraph::class, 'Google_Service_CloudSearch_AppsDynamiteSharedTextParagraph');
