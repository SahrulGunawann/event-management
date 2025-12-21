<?php


namespace Google\Service\Batch;

class NetworkPolicy extends \Google\Collection
{
  protected $collection_key = 'networkInterfaces';
  protected $networkInterfacesType = NetworkInterface::class;
  protected $networkInterfacesDataType = 'array';

  
  public function setNetworkInterfaces($networkInterfaces)
  {
    $this->networkInterfaces = $networkInterfaces;
  }
  
  public function getNetworkInterfaces()
  {
    return $this->networkInterfaces;
  }
}


class_alias(NetworkPolicy::class, 'Google_Service_Batch_NetworkPolicy');
