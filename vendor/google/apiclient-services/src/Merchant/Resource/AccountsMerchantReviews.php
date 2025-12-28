<?php


namespace Google\Service\Merchant\Resource;

use Google\Service\Merchant\ListMerchantReviewsResponse;
use Google\Service\Merchant\MerchantReview;
use Google\Service\Merchant\MerchantapiEmpty;


class AccountsMerchantReviews extends \Google\Service\Resource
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
    return $this->call('get', [$params], MerchantReview::class);
  }
  
  public function insert($parent, MerchantReview $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], MerchantReview::class);
  }
  
  public function listAccountsMerchantReviews($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMerchantReviewsResponse::class);
  }
}


class_alias(AccountsMerchantReviews::class, 'Google_Service_Merchant_Resource_AccountsMerchantReviews');
