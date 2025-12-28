<?php


namespace Google\Service\Forms;

class Response extends \Google\Model
{
  protected $createItemType = CreateItemResponse::class;
  protected $createItemDataType = '';

  
  public function setCreateItem(CreateItemResponse $createItem)
  {
    $this->createItem = $createItem;
  }
  
  public function getCreateItem()
  {
    return $this->createItem;
  }
}


class_alias(Response::class, 'Google_Service_Forms_Response');
