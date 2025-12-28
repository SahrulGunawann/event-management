<?php


namespace Google\Service\TrafficDirectorService;

class Address extends \Google\Model
{
  protected $envoyInternalAddressType = EnvoyInternalAddress::class;
  protected $envoyInternalAddressDataType = '';
  protected $pipeType = Pipe::class;
  protected $pipeDataType = '';
  protected $socketAddressType = SocketAddress::class;
  protected $socketAddressDataType = '';

  
  public function setEnvoyInternalAddress(EnvoyInternalAddress $envoyInternalAddress)
  {
    $this->envoyInternalAddress = $envoyInternalAddress;
  }
  
  public function getEnvoyInternalAddress()
  {
    return $this->envoyInternalAddress;
  }
  
  public function setPipe(Pipe $pipe)
  {
    $this->pipe = $pipe;
  }
  
  public function getPipe()
  {
    return $this->pipe;
  }
  
  public function setSocketAddress(SocketAddress $socketAddress)
  {
    $this->socketAddress = $socketAddress;
  }
  
  public function getSocketAddress()
  {
    return $this->socketAddress;
  }
}


class_alias(Address::class, 'Google_Service_TrafficDirectorService_Address');
