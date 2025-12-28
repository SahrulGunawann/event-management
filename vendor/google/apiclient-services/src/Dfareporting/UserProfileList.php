<?php


namespace Google\Service\Dfareporting;

class UserProfileList extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $etag;
  protected $itemsType = UserProfile::class;
  protected $itemsDataType = 'array';
  
  public $kind;

  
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
}


class_alias(UserProfileList::class, 'Google_Service_Dfareporting_UserProfileList');
