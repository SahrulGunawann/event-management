<?php


namespace Google\Service\ShoppingContent;

class ListRepricingProductReportsResponse extends \Google\Collection
{
  protected $collection_key = 'repricingProductReports';
  
  public $nextPageToken;
  
  public $repricingProductReports;
  protected $repricingProductReportsType = RepricingProductReport::class;
  protected $repricingProductReportsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRepricingProductReports($repricingProductReports)
  {
    $this->repricingProductReports = $repricingProductReports;
  }
  
  public function getRepricingProductReports()
  {
    return $this->repricingProductReports;
  }
}


class_alias(ListRepricingProductReportsResponse::class, 'Google_Service_ShoppingContent_ListRepricingProductReportsResponse');
