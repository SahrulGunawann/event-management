<?php


namespace Google\Service\AndroidPublisher;

class ListingsListResponse extends \Google\Collection
{
  protected $collection_key = 'listings';
  
  public $kind;
  protected $listingsType = Listing::class;
  protected $listingsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setListings($listings)
  {
    $this->listings = $listings;
  }
  
  public function getListings()
  {
    return $this->listings;
  }
}


class_alias(ListingsListResponse::class, 'Google_Service_AndroidPublisher_ListingsListResponse');
