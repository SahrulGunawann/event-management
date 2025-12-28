<?php


namespace Google\Service\Dfareporting;

class BrowsersListResponse extends \Google\Collection
{
  protected $collection_key = 'browsers';
  protected $browsersType = Browser::class;
  protected $browsersDataType = 'array';
  
  public $kind;

  
  public function setBrowsers($browsers)
  {
    $this->browsers = $browsers;
  }
  
  public function getBrowsers()
  {
    return $this->browsers;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(BrowsersListResponse::class, 'Google_Service_Dfareporting_BrowsersListResponse');
