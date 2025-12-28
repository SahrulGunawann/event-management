<?php


namespace Google\Service\ShoppingContent;

class ListCssesResponse extends \Google\Collection
{
  protected $collection_key = 'csses';
  protected $cssesType = Css::class;
  protected $cssesDataType = 'array';
  
  public $nextPageToken;

  
  public function setCsses($csses)
  {
    $this->csses = $csses;
  }
  
  public function getCsses()
  {
    return $this->csses;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListCssesResponse::class, 'Google_Service_ShoppingContent_ListCssesResponse');
