<?php


namespace Google\Service\AndroidPublisher;

class InappproductsListResponse extends \Google\Collection
{
  protected $collection_key = 'inappproduct';
  protected $inappproductType = InAppProduct::class;
  protected $inappproductDataType = 'array';
  
  public $kind;
  protected $pageInfoType = PageInfo::class;
  protected $pageInfoDataType = '';
  protected $tokenPaginationType = TokenPagination::class;
  protected $tokenPaginationDataType = '';

  
  public function setInappproduct($inappproduct)
  {
    $this->inappproduct = $inappproduct;
  }
  
  public function getInappproduct()
  {
    return $this->inappproduct;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPageInfo(PageInfo $pageInfo)
  {
    $this->pageInfo = $pageInfo;
  }
  
  public function getPageInfo()
  {
    return $this->pageInfo;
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


class_alias(InappproductsListResponse::class, 'Google_Service_AndroidPublisher_InappproductsListResponse');
