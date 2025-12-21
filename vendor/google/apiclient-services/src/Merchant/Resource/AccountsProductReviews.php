<?php


namespace Google\Service\Merchant\Resource;

use Google\Service\Merchant\ListProductReviewsResponse;
use Google\Service\Merchant\MerchantapiEmpty;
use Google\Service\Merchant\ProductReview;


class AccountsProductReviews extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], MerchantapiEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ProductReview::class);
  }
  
  public function insert($parent, ProductReview $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], ProductReview::class);
  }
  
  public function listAccountsProductReviews($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListProductReviewsResponse::class);
  }
}


class_alias(AccountsProductReviews::class, 'Google_Service_Merchant_Resource_AccountsProductReviews');
