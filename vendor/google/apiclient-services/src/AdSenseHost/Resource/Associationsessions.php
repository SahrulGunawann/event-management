<?php


namespace Google\Service\AdSenseHost\Resource;

use Google\Service\AdSenseHost\AssociationSession;


class Associationsessions extends \Google\Service\Resource
{
  
  public function start($productCode, $websiteUrl, $optParams = [])
  {
    $params = ['productCode' => $productCode, 'websiteUrl' => $websiteUrl];
    $params = array_merge($params, $optParams);
    return $this->call('start', [$params], AssociationSession::class);
  }
  
  public function verify($token, $optParams = [])
  {
    $params = ['token' => $token];
    $params = array_merge($params, $optParams);
    return $this->call('verify', [$params], AssociationSession::class);
  }
}


class_alias(Associationsessions::class, 'Google_Service_AdSenseHost_Resource_Associationsessions');
