<?php


namespace Google\Service\Blogger;

class BlogPosts extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = Post::class;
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


class_alias(BlogPosts::class, 'Google_Service_Blogger_BlogPosts');
