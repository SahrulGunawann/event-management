<?php


namespace Google\Service\Vault;

class SitesUrlInfo extends \Google\Collection
{
  protected $collection_key = 'urls';
  
  public $urls;

  
  public function setUrls($urls)
  {
    $this->urls = $urls;
  }
  
  public function getUrls()
  {
    return $this->urls;
  }
}


class_alias(SitesUrlInfo::class, 'Google_Service_Vault_SitesUrlInfo');
