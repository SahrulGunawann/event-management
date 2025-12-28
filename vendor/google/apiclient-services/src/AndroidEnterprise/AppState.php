<?php


namespace Google\Service\AndroidEnterprise;

class AppState extends \Google\Collection
{
  protected $collection_key = 'keyedAppState';
  protected $keyedAppStateType = KeyedAppState::class;
  protected $keyedAppStateDataType = 'array';
  
  public $packageName;

  
  public function setKeyedAppState($keyedAppState)
  {
    $this->keyedAppState = $keyedAppState;
  }
  
  public function getKeyedAppState()
  {
    return $this->keyedAppState;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
}


class_alias(AppState::class, 'Google_Service_AndroidEnterprise_AppState');
