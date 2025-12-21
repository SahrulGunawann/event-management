<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageTextParagraph extends \Google\Model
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


class_alias(AppsDynamiteStorageTextParagraph::class, 'Google_Service_CloudSearch_AppsDynamiteStorageTextParagraph');
