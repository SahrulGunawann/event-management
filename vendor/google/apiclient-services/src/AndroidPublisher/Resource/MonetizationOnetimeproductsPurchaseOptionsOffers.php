<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\ActivateOneTimeProductOfferRequest;
use Google\Service\AndroidPublisher\BatchDeleteOneTimeProductOffersRequest;
use Google\Service\AndroidPublisher\BatchGetOneTimeProductOffersRequest;
use Google\Service\AndroidPublisher\BatchGetOneTimeProductOffersResponse;
use Google\Service\AndroidPublisher\BatchUpdateOneTimeProductOfferStatesRequest;
use Google\Service\AndroidPublisher\BatchUpdateOneTimeProductOfferStatesResponse;
use Google\Service\AndroidPublisher\BatchUpdateOneTimeProductOffersRequest;
use Google\Service\AndroidPublisher\BatchUpdateOneTimeProductOffersResponse;
use Google\Service\AndroidPublisher\CancelOneTimeProductOfferRequest;
use Google\Service\AndroidPublisher\DeactivateOneTimeProductOfferRequest;
use Google\Service\AndroidPublisher\ListOneTimeProductOffersResponse;
use Google\Service\AndroidPublisher\OneTimeProductOffer;


class MonetizationOnetimeproductsPurchaseOptionsOffers extends \Google\Service\Resource
{
  
  public function activate($packageName, $productId, $purchaseOptionId, $offerId, ActivateOneTimeProductOfferRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'purchaseOptionId' => $purchaseOptionId, 'offerId' => $offerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('activate', [$params], OneTimeProductOffer::class);
  }
  
  public function batchDelete($packageName, $productId, $purchaseOptionId, BatchDeleteOneTimeProductOffersRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'purchaseOptionId' => $purchaseOptionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchDelete', [$params]);
  }
  
  public function batchGet($packageName, $productId, $purchaseOptionId, BatchGetOneTimeProductOffersRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'purchaseOptionId' => $purchaseOptionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchGet', [$params], BatchGetOneTimeProductOffersResponse::class);
  }
  
  public function batchUpdate($packageName, $productId, $purchaseOptionId, BatchUpdateOneTimeProductOffersRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'purchaseOptionId' => $purchaseOptionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdate', [$params], BatchUpdateOneTimeProductOffersResponse::class);
  }
  
  public function batchUpdateStates($packageName, $productId, $purchaseOptionId, BatchUpdateOneTimeProductOfferStatesRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'purchaseOptionId' => $purchaseOptionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdateStates', [$params], BatchUpdateOneTimeProductOfferStatesResponse::class);
  }
  
  public function cancel($packageName, $productId, $purchaseOptionId, $offerId, CancelOneTimeProductOfferRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'purchaseOptionId' => $purchaseOptionId, 'offerId' => $offerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], OneTimeProductOffer::class);
  }
  
  public function deactivate($packageName, $productId, $purchaseOptionId, $offerId, DeactivateOneTimeProductOfferRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'purchaseOptionId' => $purchaseOptionId, 'offerId' => $offerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('deactivate', [$params], OneTimeProductOffer::class);
  }
  
  public function listMonetizationOnetimeproductsPurchaseOptionsOffers($packageName, $productId, $purchaseOptionId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'productId' => $productId, 'purchaseOptionId' => $purchaseOptionId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListOneTimeProductOffersResponse::class);
  }
}


class_alias(MonetizationOnetimeproductsPurchaseOptionsOffers::class, 'Google_Service_AndroidPublisher_Resource_MonetizationOnetimeproductsPurchaseOptionsOffers');
