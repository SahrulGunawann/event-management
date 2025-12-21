<?php


namespace Google\Service\Merchant;

class ListProductReviewsResponse extends \Google\Collection
{
  protected $collection_key = 'productReviews';
  
  public $nextPageToken;
  protected $productReviewsType = ProductReview::class;
  protected $productReviewsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProductReviews($productReviews)
  {
    $this->productReviews = $productReviews;
  }
  
  public function getProductReviews()
  {
    return $this->productReviews;
  }
}


class_alias(ListProductReviewsResponse::class, 'Google_Service_Merchant_ListProductReviewsResponse');
