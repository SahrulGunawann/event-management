<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ProvisionProjectRequestSaasParams extends \Google\Model
{
  
  public $acceptBizQos;
  
  public $isBiz;

  
  public function setAcceptBizQos($acceptBizQos)
  {
    $this->acceptBizQos = $acceptBizQos;
  }
  
  public function getAcceptBizQos()
  {
    return $this->acceptBizQos;
  }
  
  public function setIsBiz($isBiz)
  {
    $this->isBiz = $isBiz;
  }
  
  public function getIsBiz()
  {
    return $this->isBiz;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ProvisionProjectRequestSaasParams::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ProvisionProjectRequestSaasParams');
