<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Intent extends \Google\Collection
{
  protected $collection_key = 'extraData';
  protected $extraDataType = GoogleAppsCardV1ExtraData::class;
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


class_alias(GoogleAppsCardV1Intent::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Intent');
