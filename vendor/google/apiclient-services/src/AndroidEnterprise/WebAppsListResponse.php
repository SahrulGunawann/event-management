<?php


namespace Google\Service\AndroidEnterprise;

class WebAppsListResponse extends \Google\Collection
{
  protected $collection_key = 'webApp';
  protected $webAppType = WebApp::class;
  protected $webAppDataType = 'array';

  
  public function setWebApp($webApp)
  {
    $this->webApp = $webApp;
  }
  
  public function getWebApp()
  {
    return $this->webApp;
  }
}


class_alias(WebAppsListResponse::class, 'Google_Service_AndroidEnterprise_WebAppsListResponse');
