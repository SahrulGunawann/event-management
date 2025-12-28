<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedOpenLinkAppUriIntent extends \Google\Collection
{
  protected $collection_key = 'extraData';
  protected $extraDataType = AppsDynamiteSharedOpenLinkAppUriIntentExtraData::class;
  protected $extraDataDataType = 'array';
  public $extraData;
  
  public $intentAction;

  
  public function setExtraData($extraData)
  {
    $this->extraData = $extraData;
  }
  
  public function getExtraData()
  {
    return $this->extraData;
  }
  
  public function setIntentAction($intentAction)
  {
    $this->intentAction = $intentAction;
  }
  
  public function getIntentAction()
  {
    return $this->intentAction;
  }
}


class_alias(AppsDynamiteSharedOpenLinkAppUriIntent::class, 'Google_Service_CloudSearch_AppsDynamiteSharedOpenLinkAppUriIntent');
