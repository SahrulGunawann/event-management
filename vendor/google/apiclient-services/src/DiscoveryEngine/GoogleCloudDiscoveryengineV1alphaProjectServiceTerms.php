<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaProjectServiceTerms extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_TERMS_ACCEPTED = 'TERMS_ACCEPTED';
  
  public const STATE_TERMS_PENDING = 'TERMS_PENDING';
  
  public const STATE_TERMS_DECLINED = 'TERMS_DECLINED';
  
  public $acceptTime;
  
  public $declineTime;
  
  public $id;
  
  public $state;
  
  public $version;

  
  public function setAcceptTime($acceptTime)
  {
    $this->acceptTime = $acceptTime;
  }
  
  public function getAcceptTime()
  {
    return $this->acceptTime;
  }
  
  public function setDeclineTime($declineTime)
  {
    $this->declineTime = $declineTime;
  }
  
  public function getDeclineTime()
  {
    return $this->declineTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaProjectServiceTerms::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaProjectServiceTerms');
