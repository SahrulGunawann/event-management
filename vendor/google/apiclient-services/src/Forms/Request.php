<?php


namespace Google\Service\Forms;

class Request extends \Google\Model
{
  protected $createItemType = CreateItemRequest::class;
  protected $createItemDataType = '';
  protected $deleteItemType = DeleteItemRequest::class;
  protected $deleteItemDataType = '';
  protected $moveItemType = MoveItemRequest::class;
  protected $moveItemDataType = '';
  protected $updateFormInfoType = UpdateFormInfoRequest::class;
  protected $updateFormInfoDataType = '';
  protected $updateItemType = UpdateItemRequest::class;
  protected $updateItemDataType = '';
  protected $updateSettingsType = UpdateSettingsRequest::class;
  protected $updateSettingsDataType = '';

  
  public function setCreateItem(CreateItemRequest $createItem)
  {
    $this->createItem = $createItem;
  }
  
  public function getCreateItem()
  {
    return $this->createItem;
  }
  
  public function setDeleteItem(DeleteItemRequest $deleteItem)
  {
    $this->deleteItem = $deleteItem;
  }
  
  public function getDeleteItem()
  {
    return $this->deleteItem;
  }
  
  public function setMoveItem(MoveItemRequest $moveItem)
  {
    $this->moveItem = $moveItem;
  }
  
  public function getMoveItem()
  {
    return $this->moveItem;
  }
  
  public function setUpdateFormInfo(UpdateFormInfoRequest $updateFormInfo)
  {
    $this->updateFormInfo = $updateFormInfo;
  }
  
  public function getUpdateFormInfo()
  {
    return $this->updateFormInfo;
  }
  
  public function setUpdateItem(UpdateItemRequest $updateItem)
  {
    $this->updateItem = $updateItem;
  }
  
  public function getUpdateItem()
  {
    return $this->updateItem;
  }
  
  public function setUpdateSettings(UpdateSettingsRequest $updateSettings)
  {
    $this->updateSettings = $updateSettings;
  }
  
  public function getUpdateSettings()
  {
    return $this->updateSettings;
  }
}


class_alias(Request::class, 'Google_Service_Forms_Request');
