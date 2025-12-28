<?php


namespace Google\Service\Backupdr;

class ManagementURI extends \Google\Model
{
  
  public $api;
  
  public $webUi;

  
  public function setApi($api)
  {
    $this->api = $api;
  }
  
  public function getApi()
  {
    return $this->api;
  }
  
  public function setWebUi($webUi)
  {
    $this->webUi = $webUi;
  }
  
  public function getWebUi()
  {
    return $this->webUi;
  }
}


class_alias(ManagementURI::class, 'Google_Service_Backupdr_ManagementURI');
