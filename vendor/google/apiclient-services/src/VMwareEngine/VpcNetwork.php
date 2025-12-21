<?php


namespace Google\Service\VMwareEngine;

class VpcNetwork extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_INTRANET = 'INTRANET';
  
  public const TYPE_INTERNET = 'INTERNET';
  
  public const TYPE_GOOGLE_CLOUD = 'GOOGLE_CLOUD';
  
  public $network;
  
  public $type;

  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(VpcNetwork::class, 'Google_Service_VMwareEngine_VpcNetwork');
