<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteIntegrationConfigMutation extends \Google\Model
{
  protected $addAppType = AppsDynamiteAppId::class;
  protected $addAppDataType = '';
  protected $addPinnedItemType = AppsDynamitePinnedItemId::class;
  protected $addPinnedItemDataType = '';
  protected $removeAppType = AppsDynamiteAppId::class;
  protected $removeAppDataType = '';
  protected $removePinnedItemType = AppsDynamitePinnedItemId::class;
  protected $removePinnedItemDataType = '';

  
  public function setAddApp(AppsDynamiteAppId $addApp)
  {
    $this->addApp = $addApp;
  }
  
  public function getAddApp()
  {
    return $this->addApp;
  }
  
  public function setAddPinnedItem(AppsDynamitePinnedItemId $addPinnedItem)
  {
    $this->addPinnedItem = $addPinnedItem;
  }
  
  public function getAddPinnedItem()
  {
    return $this->addPinnedItem;
  }
  
  public function setRemoveApp(AppsDynamiteAppId $removeApp)
  {
    $this->removeApp = $removeApp;
  }
  
  public function getRemoveApp()
  {
    return $this->removeApp;
  }
  
  public function setRemovePinnedItem(AppsDynamitePinnedItemId $removePinnedItem)
  {
    $this->removePinnedItem = $removePinnedItem;
  }
  
  public function getRemovePinnedItem()
  {
    return $this->removePinnedItem;
  }
}


class_alias(AppsDynamiteIntegrationConfigMutation::class, 'Google_Service_CloudSearch_AppsDynamiteIntegrationConfigMutation');
