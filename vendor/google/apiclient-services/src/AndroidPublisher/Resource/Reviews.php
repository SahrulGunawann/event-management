<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\Review;
use Google\Service\AndroidPublisher\ReviewsListResponse;
use Google\Service\AndroidPublisher\ReviewsReplyRequest;
use Google\Service\AndroidPublisher\ReviewsReplyResponse;


class Reviews extends \Google\Service\Resource
{
  
  public function get($packageName, $reviewId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'reviewId' => $reviewId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Review::class);
  }
  
  public function listReviews($packageName, $optParams = [])
  {
    $params = ['packageName' => $packageName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ReviewsListResponse::class);
  }
  
  public function reply($packageName, $reviewId, ReviewsReplyRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'reviewId' => $reviewId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reply', [$params], ReviewsReplyResponse::class);
  }
}


class_alias(Reviews::class, 'Google_Service_AndroidPublisher_Resource_Reviews');
