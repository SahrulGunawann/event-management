<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ReturnShippingLabel;


class OrderreturnsLabels extends \Google\Service\Resource
{
  
  public function create($merchantId, $returnId, ReturnShippingLabel $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'returnId' => $returnId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ReturnShippingLabel::class);
  }
}


class_alias(OrderreturnsLabels::class, 'Google_Service_ShoppingContent_Resource_OrderreturnsLabels');
