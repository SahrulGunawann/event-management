<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\SetPassUpdateNoticeRequest;
use Google\Service\Walletobjects\SetPassUpdateNoticeResponse;


class WalletobjectsV1PrivateContent extends \Google\Service\Resource
{
  
  public function setPassUpdateNotice(SetPassUpdateNoticeRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setPassUpdateNotice', [$params], SetPassUpdateNoticeResponse::class);
  }
}


class_alias(WalletobjectsV1PrivateContent::class, 'Google_Service_Walletobjects_Resource_WalletobjectsV1PrivateContent');
