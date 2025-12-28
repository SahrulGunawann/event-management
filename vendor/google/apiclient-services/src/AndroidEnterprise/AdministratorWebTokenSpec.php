<?php


namespace Google\Service\AndroidEnterprise;

class AdministratorWebTokenSpec extends \Google\Collection
{
  protected $collection_key = 'permission';
  protected $managedConfigurationsType = AdministratorWebTokenSpecManagedConfigurations::class;
  protected $managedConfigurationsDataType = '';
  
  public $parent;
  
  public $permission;
  protected $playSearchType = AdministratorWebTokenSpecPlaySearch::class;
  protected $playSearchDataType = '';
  protected $privateAppsType = AdministratorWebTokenSpecPrivateApps::class;
  protected $privateAppsDataType = '';
  protected $storeBuilderType = AdministratorWebTokenSpecStoreBuilder::class;
  protected $storeBuilderDataType = '';
  protected $webAppsType = AdministratorWebTokenSpecWebApps::class;
  protected $webAppsDataType = '';
  protected $zeroTouchType = AdministratorWebTokenSpecZeroTouch::class;
  protected $zeroTouchDataType = '';

  
  public function setManagedConfigurations(AdministratorWebTokenSpecManagedConfigurations $managedConfigurations)
  {
    $this->managedConfigurations = $managedConfigurations;
  }
  
  public function getManagedConfigurations()
  {
    return $this->managedConfigurations;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
  
  public function setPlaySearch(AdministratorWebTokenSpecPlaySearch $playSearch)
  {
    $this->playSearch = $playSearch;
  }
  
  public function getPlaySearch()
  {
    return $this->playSearch;
  }
  
  public function setPrivateApps(AdministratorWebTokenSpecPrivateApps $privateApps)
  {
    $this->privateApps = $privateApps;
  }
  
  public function getPrivateApps()
  {
    return $this->privateApps;
  }
  
  public function setStoreBuilder(AdministratorWebTokenSpecStoreBuilder $storeBuilder)
  {
    $this->storeBuilder = $storeBuilder;
  }
  
  public function getStoreBuilder()
  {
    return $this->storeBuilder;
  }
  
  public function setWebApps(AdministratorWebTokenSpecWebApps $webApps)
  {
    $this->webApps = $webApps;
  }
  
  public function getWebApps()
  {
    return $this->webApps;
  }
  
  public function setZeroTouch(AdministratorWebTokenSpecZeroTouch $zeroTouch)
  {
    $this->zeroTouch = $zeroTouch;
  }
  
  public function getZeroTouch()
  {
    return $this->zeroTouch;
  }
}


class_alias(AdministratorWebTokenSpec::class, 'Google_Service_AndroidEnterprise_AdministratorWebTokenSpec');
