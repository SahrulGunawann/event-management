<?php


namespace Google\Service\Digitalassetlinks;

class Asset extends \Google\Model
{
  protected $androidAppType = AndroidAppAsset::class;
  protected $androidAppDataType = '';
  protected $webType = WebAsset::class;
  protected $webDataType = '';

  
  public function setAndroidApp(AndroidAppAsset $androidApp)
  {
    $this->androidApp = $androidApp;
  }
  
  public function getAndroidApp()
  {
    return $this->androidApp;
  }
  
  public function setWeb(WebAsset $web)
  {
    $this->web = $web;
  }
  
  public function getWeb()
  {
    return $this->web;
  }
}


class_alias(Asset::class, 'Google_Service_Digitalassetlinks_Asset');
