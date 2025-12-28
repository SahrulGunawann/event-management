<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2CollectUserEventRequest extends \Google\Model
{
  
  public $ets;
  
  public $prebuiltRule;
  
  public $rawJson;
  
  public $uri;
  
  public $userEvent;

  
  public function setEts($ets)
  {
    $this->ets = $ets;
  }
  
  public function getEts()
  {
    return $this->ets;
  }
  
  public function setPrebuiltRule($prebuiltRule)
  {
    $this->prebuiltRule = $prebuiltRule;
  }
  
  public function getPrebuiltRule()
  {
    return $this->prebuiltRule;
  }
  
  public function setRawJson($rawJson)
  {
    $this->rawJson = $rawJson;
  }
  
  public function getRawJson()
  {
    return $this->rawJson;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setUserEvent($userEvent)
  {
    $this->userEvent = $userEvent;
  }
  
  public function getUserEvent()
  {
    return $this->userEvent;
  }
}


class_alias(GoogleCloudRetailV2CollectUserEventRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2CollectUserEventRequest');
