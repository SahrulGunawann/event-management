<?php


namespace Google\Service\BlockchainNodeEngine;

class ConnectionInfo extends \Google\Model
{
  protected $endpointInfoType = EndpointInfo::class;
  protected $endpointInfoDataType = '';
  
  public $serviceAttachment;

  
  public function setEndpointInfo(EndpointInfo $endpointInfo)
  {
    $this->endpointInfo = $endpointInfo;
  }
  
  public function getEndpointInfo()
  {
    return $this->endpointInfo;
  }
  
  public function setServiceAttachment($serviceAttachment)
  {
    $this->serviceAttachment = $serviceAttachment;
  }
  
  public function getServiceAttachment()
  {
    return $this->serviceAttachment;
  }
}


class_alias(ConnectionInfo::class, 'Google_Service_BlockchainNodeEngine_ConnectionInfo');
