<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageOpenLinkAppUriIntent extends \Google\Collection
{
  protected $collection_key = 'extraData';
  protected $extraDataType = AppsDynamiteStorageOpenLinkAppUriIntentExtraData::class;
  protected $extraDataDataType = 'array';
  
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


class_alias(AppsDynamiteStorageOpenLinkAppUriIntent::class, 'Google_Service_CloudSearch_AppsDynamiteStorageOpenLinkAppUriIntent');
