<?php


namespace Google\Service\AndroidManagement;

class GenerateEnterpriseUpgradeUrlResponse extends \Google\Model
{
  
  public $url;

  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(GenerateEnterpriseUpgradeUrlResponse::class, 'Google_Service_AndroidManagement_GenerateEnterpriseUpgradeUrlResponse');
