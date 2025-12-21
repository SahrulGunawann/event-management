<?php


namespace Google\Service\SearchConsole;

class BlockedResource extends \Google\Model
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


class_alias(BlockedResource::class, 'Google_Service_SearchConsole_BlockedResource');
