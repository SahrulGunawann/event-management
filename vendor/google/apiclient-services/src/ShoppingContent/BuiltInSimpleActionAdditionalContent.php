<?php


namespace Google\Service\ShoppingContent;

class BuiltInSimpleActionAdditionalContent extends \Google\Collection
{
  protected $collection_key = 'paragraphs';
  
  public $paragraphs;
  
  public $title;

  
  public function setParagraphs($paragraphs)
  {
    $this->paragraphs = $paragraphs;
  }
  
  public function getParagraphs()
  {
    return $this->paragraphs;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(BuiltInSimpleActionAdditionalContent::class, 'Google_Service_ShoppingContent_BuiltInSimpleActionAdditionalContent');
