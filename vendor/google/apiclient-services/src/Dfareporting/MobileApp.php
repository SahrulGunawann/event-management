<?php


namespace Google\Service\Dfareporting;

class MobileApp extends \Google\Model
{
  public const DIRECTORY_UNKNOWN = 'UNKNOWN';
  public const DIRECTORY_APPLE_APP_STORE = 'APPLE_APP_STORE';
  public const DIRECTORY_GOOGLE_PLAY_STORE = 'GOOGLE_PLAY_STORE';
  public const DIRECTORY_ROKU_APP_STORE = 'ROKU_APP_STORE';
  public const DIRECTORY_AMAZON_FIRETV_APP_STORE = 'AMAZON_FIRETV_APP_STORE';
  public const DIRECTORY_PLAYSTATION_APP_STORE = 'PLAYSTATION_APP_STORE';
  public const DIRECTORY_APPLE_TV_APP_STORE = 'APPLE_TV_APP_STORE';
  public const DIRECTORY_XBOX_APP_STORE = 'XBOX_APP_STORE';
  public const DIRECTORY_SAMSUNG_TV_APP_STORE = 'SAMSUNG_TV_APP_STORE';
  public const DIRECTORY_ANDROID_TV_APP_STORE = 'ANDROID_TV_APP_STORE';
  public const DIRECTORY_GENERIC_CTV_APP_STORE = 'GENERIC_CTV_APP_STORE';
  
  public $directory;
  
  public $id;
  
  public $kind;
  
  public $publisherName;
  
  public $title;

  
  public function setDirectory($directory)
  {
    $this->directory = $directory;
  }
  
  public function getDirectory()
  {
    return $this->directory;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPublisherName($publisherName)
  {
    $this->publisherName = $publisherName;
  }
  
  public function getPublisherName()
  {
    return $this->publisherName;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(MobileApp::class, 'Google_Service_Dfareporting_MobileApp');
