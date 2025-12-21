<?php


namespace Google\Service\CloudTrace;

class Links extends \Google\Collection
{
  protected $collection_key = 'link';
  
  public $droppedLinksCount;
  protected $linkType = Link::class;
  protected $linkDataType = 'array';

  
  public function setDroppedLinksCount($droppedLinksCount)
  {
    $this->droppedLinksCount = $droppedLinksCount;
  }
  
  public function getDroppedLinksCount()
  {
    return $this->droppedLinksCount;
  }
  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
}


class_alias(Links::class, 'Google_Service_CloudTrace_Links');
