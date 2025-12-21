<?php


namespace Google\Service\FirebaseManagement;

class RemoveAndroidAppRequest extends \Google\Model
{
  
  public $allowMissing;
  
  public $etag;
  
  public $immediate;
  
  public $validateOnly;

  
  public function setAllowMissing($allowMissing)
  {
    $this->allowMissing = $allowMissing;
  }
  
  public function getAllowMissing()
  {
    return $this->allowMissing;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setImmediate($immediate)
  {
    $this->immediate = $immediate;
  }
  
  public function getImmediate()
  {
    return $this->immediate;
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


class_alias(RemoveAndroidAppRequest::class, 'Google_Service_FirebaseManagement_RemoveAndroidAppRequest');
