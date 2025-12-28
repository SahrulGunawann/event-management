<?php


namespace Google\Service\Merchant;

class ListMerchantReviewsResponse extends \Google\Collection
{
  protected $collection_key = 'merchantReviews';
  protected $merchantReviewsType = MerchantReview::class;
  protected $merchantReviewsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMerchantReviews($merchantReviews)
  {
    $this->merchantReviews = $merchantReviews;
  }
  
  public function getMerchantReviews()
  {
    return $this->merchantReviews;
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


class_alias(ListMerchantReviewsResponse::class, 'Google_Service_Merchant_ListMerchantReviewsResponse');
