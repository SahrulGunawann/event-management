<?php


namespace Google\Service\Digitalassetlinks;

class WebAsset extends \Google\Model
{
  
  public $site;

  
  public function setSite($site)
  {
    $this->site = $site;
  }
  
  public function getSite()
  {
    return $this->site;
  }
}


class_alias(WebAsset::class, 'Google_Service_Digitalassetlinks_WebAsset');
