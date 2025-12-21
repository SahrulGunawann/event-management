<?php


namespace Google\Service\Blogger;

class PostReplies extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Comment::class;
  protected $itemsDataType = 'array';
  
  public $selfLink;
  
  public $totalItems;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setTotalItems($totalItems)
  {
    $this->totalItems = $totalItems;
  }
  
  public function getTotalItems()
  {
    return $this->totalItems;
  }
}


class_alias(PostReplies::class, 'Google_Service_Blogger_PostReplies');
