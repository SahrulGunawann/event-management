<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeveloperBalance extends \Google\Collection
{
  protected $collection_key = 'wallets';
  protected $walletsType = GoogleCloudApigeeV1DeveloperBalanceWallet::class;
  protected $walletsDataType = 'array';

  
  public function setWallets($wallets)
  {
    $this->wallets = $wallets;
  }
  
  public function getWallets()
  {
    return $this->wallets;
  }
}


class_alias(GoogleCloudApigeeV1DeveloperBalance::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeveloperBalance');
