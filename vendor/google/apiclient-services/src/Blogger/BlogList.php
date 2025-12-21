<?php


namespace Google\Service\Blogger;

class BlogList extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $blogUserInfosType = BlogUserInfo::class;
  protected $blogUserInfosDataType = 'array';
  protected $itemsType = Blog::class;
  protected $itemsDataType = 'array';
  
  public $kind;

  
  public function setBlogUserInfos($blogUserInfos)
  {
    $this->blogUserInfos = $blogUserInfos;
  }
  
  public function getBlogUserInfos()
  {
    return $this->blogUserInfos;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(BlogList::class, 'Google_Service_Blogger_BlogList');
