<?php


namespace Google\Service\AndroidEnterprise;

class ProductsListResponse extends \Google\Collection
{
  protected $collection_key = 'product';
  protected $pageInfoType = PageInfo::class;
  protected $pageInfoDataType = '';
  protected $productType = Product::class;
  protected $productDataType = 'array';
  protected $tokenPaginationType = TokenPagination::class;
  protected $tokenPaginationDataType = '';

  
  public function setPageInfo(PageInfo $pageInfo)
  {
    $this->pageInfo = $pageInfo;
  }
  
  public function getPageInfo()
  {
    return $this->pageInfo;
  }
  
  public function setProduct($product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setTokenPagination(TokenPagination $tokenPagination)
  {
    $this->tokenPagination = $tokenPagination;
  }
  
  public function getTokenPagination()
  {
    return $this->tokenPagination;
  }
}


class_alias(ProductsListResponse::class, 'Google_Service_AndroidEnterprise_ProductsListResponse');
