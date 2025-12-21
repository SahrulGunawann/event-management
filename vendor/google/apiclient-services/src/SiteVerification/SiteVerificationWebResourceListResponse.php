<?php


namespace Google\Service\SiteVerification;

class SiteVerificationWebResourceListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $itemsType = SiteVerificationWebResourceResource::class;
  protected $itemsDataType = 'array';

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
}


class_alias(SiteVerificationWebResourceListResponse::class, 'Google_Service_SiteVerification_SiteVerificationWebResourceListResponse');
