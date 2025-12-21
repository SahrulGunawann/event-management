<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedOpenLinkAppUri extends \Google\Model
{
  protected $androidIntentType = AppsDynamiteSharedOpenLinkAppUriIntent::class;
  protected $androidIntentDataType = '';
  public $androidIntent;
  
  public $companionUri;
  
  public $iosUri;

  
  public function setAndroidIntent(AppsDynamiteSharedOpenLinkAppUriIntent $androidIntent)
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


class_alias(AppsDynamiteSharedOpenLinkAppUri::class, 'Google_Service_CloudSearch_AppsDynamiteSharedOpenLinkAppUri');
