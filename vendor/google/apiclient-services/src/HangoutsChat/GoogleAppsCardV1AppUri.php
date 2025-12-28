<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1AppUri extends \Google\Model
{
  protected $androidIntentType = GoogleAppsCardV1Intent::class;
  protected $androidIntentDataType = '';
  
  public $companionUri;
  
  public $iosUri;

  
  public function setAndroidIntent(GoogleAppsCardV1Intent $androidIntent)
  {
    $this->androidIntent = $androidIntent;
  }
  
  public function getAndroidIntent()
  {
    return $this->androidIntent;
  }
  
  public function setCompanionUri($companionUri)
  {
    $this->companionUri = $companionUri;
  }
  
  public function getCompanionUri()
  {
    return $this->companionUri;
  }
  
  public function setIosUri($iosUri)
  {
    $this->iosUri = $iosUri;
  }
  
  public function getIosUri()
  {
    return $this->iosUri;
  }
}


class_alias(GoogleAppsCardV1AppUri::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1AppUri');
