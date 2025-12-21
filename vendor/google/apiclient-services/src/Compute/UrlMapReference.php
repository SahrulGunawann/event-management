<?php


namespace Google\Service\Compute;

class UrlMapReference extends \Google\Model
{
  
  public $urlMap;

  
  public function setUrlMap($urlMap)
  {
    $this->urlMap = $urlMap;
  }
  
  public function getUrlMap()
  {
    return $this->urlMap;
  }
}


class_alias(UrlMapReference::class, 'Google_Service_Compute_UrlMapReference');
