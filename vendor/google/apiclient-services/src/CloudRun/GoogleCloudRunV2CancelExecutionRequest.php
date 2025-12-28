<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2CancelExecutionRequest extends \Google\Model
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


class_alias(GoogleCloudRunV2CancelExecutionRequest::class, 'Google_Service_CloudRun_GoogleCloudRunV2CancelExecutionRequest');
