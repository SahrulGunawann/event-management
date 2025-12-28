<?php


namespace Google\Service\AdExchangeBuyerII;

class AppContext extends \Google\Collection
{
  protected $collection_key = 'appTypes';
  
  public $appTypes;

  
  public function setAppTypes($appTypes)
  {
    $this->appTypes = $appTypes;
  }
  
  public function getAppTypes()
  {
    return $this->appTypes;
  }
}


class_alias(AppContext::class, 'Google_Service_AdExchangeBuyerII_AppContext');
