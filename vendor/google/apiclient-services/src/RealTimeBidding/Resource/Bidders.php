<?php


namespace Google\Service\RealTimeBidding\Resource;

use Google\Service\RealTimeBidding\Bidder;
use Google\Service\RealTimeBidding\ListBiddersResponse;


class Bidders extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Bidder::class);
  }
  
  public function listBidders($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBiddersResponse::class);
  }
}


class_alias(Bidders::class, 'Google_Service_RealTimeBidding_Resource_Bidders');
