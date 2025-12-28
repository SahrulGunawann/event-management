<?php


namespace Google\Service\Slides;

class TextContent extends \Google\Collection
{
  protected $collection_key = 'textElements';
  protected $listsType = SlidesList::class;
  protected $listsDataType = 'map';
  protected $textElementsType = TextElement::class;
  protected $textElementsDataType = 'array';

  
  public function setLists($lists)
  {
    $this->lists = $lists;
  }
  
  public function getLists()
  {
    return $this->lists;
  }
  
  public function setTextElements($textElements)
  {
    $this->textElements = $textElements;
  }
  
  public function getTextElements()
  {
    return $this->textElements;
  }
}


class_alias(TextContent::class, 'Google_Service_Slides_TextContent');
