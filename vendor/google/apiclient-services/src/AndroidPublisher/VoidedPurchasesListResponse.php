<?php


namespace Google\Service\AndroidPublisher;

class VoidedPurchasesListResponse extends \Google\Collection
{
  protected $collection_key = 'voidedPurchases';
  protected $pageInfoType = PageInfo::class;
  protected $pageInfoDataType = '';
  protected $tokenPaginationType = TokenPagination::class;
  protected $tokenPaginationDataType = '';
  protected $voidedPurchasesType = VoidedPurchase::class;
  protected $voidedPurchasesDataType = 'array';

  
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
  
  public function setVoidedPurchases($voidedPurchases)
  {
    $this->voidedPurchases = $voidedPurchases;
  }
  
  public function getVoidedPurchases()
  {
    return $this->voidedPurchases;
  }
}


class_alias(VoidedPurchasesListResponse::class, 'Google_Service_AndroidPublisher_VoidedPurchasesListResponse');
