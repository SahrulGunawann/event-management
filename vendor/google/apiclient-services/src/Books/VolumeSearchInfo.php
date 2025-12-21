<?php


namespace Google\Service\Books;

class VolumeSearchInfo extends \Google\Model
{
  
  public $textSnippet;

  
  public function setTextSnippet($textSnippet)
  {
    $this->textSnippet = $textSnippet;
  }
  
  public function getTextSnippet()
  {
    return $this->textSnippet;
  }
}


class_alias(VolumeSearchInfo::class, 'Google_Service_Books_VolumeSearchInfo');
