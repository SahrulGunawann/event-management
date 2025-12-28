<?php


namespace Google\Service\Books;

class DictlayerdataCommon extends \Google\Model
{
  
  public $title;

  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(DictlayerdataCommon::class, 'Google_Service_Books_DictlayerdataCommon');
