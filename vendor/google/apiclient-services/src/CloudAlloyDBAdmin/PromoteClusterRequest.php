<?php


namespace Google\Service\CloudAlloyDBAdmin;

class PromoteClusterRequest extends \Google\Model
{
  
  public $etag;
  
  public $requestId;
  
  public $validateOnly;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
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


class_alias(PromoteClusterRequest::class, 'Google_Service_CloudAlloyDBAdmin_PromoteClusterRequest');
