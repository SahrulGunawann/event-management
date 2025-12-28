<?php


namespace Google\Service\AndroidEnterprise;

class StoreLayoutPagesListResponse extends \Google\Collection
{
  protected $collection_key = 'page';
  protected $pageType = StorePage::class;
  protected $pageDataType = 'array';

  
  public function setPage($page)
  {
    $this->page = $page;
  }
  
  public function getPage()
  {
    return $this->page;
  }
}


class_alias(StoreLayoutPagesListResponse::class, 'Google_Service_AndroidEnterprise_StoreLayoutPagesListResponse');
