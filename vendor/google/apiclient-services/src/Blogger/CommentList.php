<?php


namespace Google\Service\Blogger;

class CommentList extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $etag;
  protected $itemsType = Comment::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;
  
  public $prevPageToken;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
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
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPrevPageToken($prevPageToken)
  {
    $this->prevPageToken = $prevPageToken;
  }
  
  public function getPrevPageToken()
  {
    return $this->prevPageToken;
  }
}


class_alias(CommentList::class, 'Google_Service_Blogger_CommentList');
