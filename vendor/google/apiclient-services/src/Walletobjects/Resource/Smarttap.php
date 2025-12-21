<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\SmartTap as SmartTapModel;


class Smarttap extends \Google\Service\Resource
{
  
  public function insert(SmartTapModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], SmartTapModel::class);
  }
}


class_alias(Smarttap::class, 'Google_Service_Walletobjects_Resource_Smarttap');
