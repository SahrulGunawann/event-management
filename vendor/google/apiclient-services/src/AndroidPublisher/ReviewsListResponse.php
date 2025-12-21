<?php


namespace Google\Service\AndroidPublisher;

class ReviewsListResponse extends \Google\Collection
{
  protected $collection_key = 'reviews';
  protected $pageInfoType = PageInfo::class;
  protected $pageInfoDataType = '';
  protected $reviewsType = Review::class;
  protected $reviewsDataType = 'array';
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
  
  public function setReviews($reviews)
  {
    $this->reviews = $reviews;
  }
  
  public function getReviews()
  {
    return $this->reviews;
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


class_alias(ReviewsListResponse::class, 'Google_Service_AndroidPublisher_ReviewsListResponse');
