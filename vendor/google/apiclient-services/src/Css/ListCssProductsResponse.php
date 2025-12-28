<?php


namespace Google\Service\Css;

class ListCssProductsResponse extends \Google\Collection
{
  protected $collection_key = 'cssProducts';
  protected $cssProductsType = CssProduct::class;
  protected $cssProductsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCssProducts($cssProducts)
  {
    $this->cssProducts = $cssProducts;
  }
  
  public function getCssProducts()
  {
    return $this->cssProducts;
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


class_alias(ListCssProductsResponse::class, 'Google_Service_Css_ListCssProductsResponse');
