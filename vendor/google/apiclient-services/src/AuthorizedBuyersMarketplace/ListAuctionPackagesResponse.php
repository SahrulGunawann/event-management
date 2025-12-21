<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class ListAuctionPackagesResponse extends \Google\Collection
{
  protected $collection_key = 'auctionPackages';
  protected $auctionPackagesType = AuctionPackage::class;
  protected $auctionPackagesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAuctionPackages($auctionPackages)
  {
    $this->auctionPackages = $auctionPackages;
  }
  
  public function getAuctionPackages()
  {
    return $this->auctionPackages;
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


class_alias(ListAuctionPackagesResponse::class, 'Google_Service_AuthorizedBuyersMarketplace_ListAuctionPackagesResponse');
