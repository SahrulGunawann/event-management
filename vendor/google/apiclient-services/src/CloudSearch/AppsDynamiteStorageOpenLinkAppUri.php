<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageOpenLinkAppUri extends \Google\Model
{
  protected $androidIntentType = AppsDynamiteStorageOpenLinkAppUriIntent::class;
  protected $androidIntentDataType = '';
  
  public $companionUri;
  
  public $iosUri;

  
  public function setAndroidIntent(AppsDynamiteStorageOpenLinkAppUriIntent $androidIntent)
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


class_alias(AppsDynamiteStorageOpenLinkAppUri::class, 'Google_Service_CloudSearch_AppsDynamiteStorageOpenLinkAppUri');
