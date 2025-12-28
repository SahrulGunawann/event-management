<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\OrderinvoicesCreateChargeInvoiceRequest;
use Google\Service\ShoppingContent\OrderinvoicesCreateChargeInvoiceResponse;
use Google\Service\ShoppingContent\OrderinvoicesCreateRefundInvoiceRequest;
use Google\Service\ShoppingContent\OrderinvoicesCreateRefundInvoiceResponse;


class Orderinvoices extends \Google\Service\Resource
{
  
  public function createchargeinvoice($merchantId, $orderId, OrderinvoicesCreateChargeInvoiceRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'orderId' => $orderId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createchargeinvoice', [$params], OrderinvoicesCreateChargeInvoiceResponse::class);
  }
  
  public function createrefundinvoice($merchantId, $orderId, OrderinvoicesCreateRefundInvoiceRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'orderId' => $orderId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createrefundinvoice', [$params], OrderinvoicesCreateRefundInvoiceResponse::class);
  }
}


class_alias(Orderinvoices::class, 'Google_Service_ShoppingContent_Resource_Orderinvoices');
