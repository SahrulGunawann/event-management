<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaUpdateSessionRequest extends \Google\Model
{
  protected $sessionType = GoogleCloudDiscoveryengineV1alphaSession::class;
  protected $sessionDataType = '';
  
  public $updateMask;

  
  public function setSession(GoogleCloudDiscoveryengineV1alphaSession $session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaUpdateSessionRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaUpdateSessionRequest');
