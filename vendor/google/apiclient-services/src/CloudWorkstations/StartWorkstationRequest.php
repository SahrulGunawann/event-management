<?php


namespace Google\Service\CloudWorkstations;

class StartWorkstationRequest extends \Google\Model
{
  
  public $boostConfig;
  
  public $etag;
  
  public $validateOnly;

  
  public function setBoostConfig($boostConfig)
  {
    $this->boostConfig = $boostConfig;
  }
  
  public function getBoostConfig()
  {
    return $this->boostConfig;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(StartWorkstationRequest::class, 'Google_Service_CloudWorkstations_StartWorkstationRequest');
