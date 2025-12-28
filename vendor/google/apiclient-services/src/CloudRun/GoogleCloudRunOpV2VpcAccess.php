<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2VpcAccess extends \Google\Model
{
  
  public $connector;
  
  public $egress;

  
  public function setConnector($connector)
  {
    $this->connector = $connector;
  }
  
  public function getConnector()
  {
    return $this->connector;
  }
  
  public function setEgress($egress)
  {
    $this->egress = $egress;
  }
  
  public function getEgress()
  {
    return $this->egress;
  }
}


class_alias(GoogleCloudRunOpV2VpcAccess::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2VpcAccess');
