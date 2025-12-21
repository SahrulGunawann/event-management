<?php


namespace Google\Service\CloudSearch;

class IntegrationConfigMutation extends \Google\Model
{
  protected $addAppType = AppId::class;
  protected $addAppDataType = '';
  protected $addPinnedItemType = PinnedItemId::class;
  protected $addPinnedItemDataType = '';
  protected $removeAppType = AppId::class;
  protected $removeAppDataType = '';
  protected $removePinnedItemType = PinnedItemId::class;
  protected $removePinnedItemDataType = '';

  
  public function setAddApp(AppId $addApp)
  {
    $this->addApp = $addApp;
  }
  
  public function getAddApp()
  {
    return $this->addApp;
  }
  
  public function setAddPinnedItem(PinnedItemId $addPinnedItem)
  {
    $this->addPinnedItem = $addPinnedItem;
  }
  
  public function getAddPinnedItem()
  {
    return $this->addPinnedItem;
  }
  
  public function setRemoveApp(AppId $removeApp)
  {
    $this->removeApp = $removeApp;
  }
  
  public function getRemoveApp()
  {
    return $this->removeApp;
  }
  
  public function setRemovePinnedItem(PinnedItemId $removePinnedItem)
  {
    $this->removePinnedItem = $removePinnedItem;
  }
  
  public function getRemovePinnedItem()
  {
    return $this->removePinnedItem;
  }
}


class_alias(IntegrationConfigMutation::class, 'Google_Service_CloudSearch_IntegrationConfigMutation');
