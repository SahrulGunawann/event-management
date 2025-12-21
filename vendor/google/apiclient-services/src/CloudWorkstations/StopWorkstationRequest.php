<?php


namespace Google\Service\CloudWorkstations;

class StopWorkstationRequest extends \Google\Model
{
  
  public $etag;
  
  public $validateOnly;

  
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


class_alias(StopWorkstationRequest::class, 'Google_Service_CloudWorkstations_StopWorkstationRequest');
