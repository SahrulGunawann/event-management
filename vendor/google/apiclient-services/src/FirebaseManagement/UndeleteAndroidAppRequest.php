<?php


namespace Google\Service\FirebaseManagement;

class UndeleteAndroidAppRequest extends \Google\Model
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


class_alias(UndeleteAndroidAppRequest::class, 'Google_Service_FirebaseManagement_UndeleteAndroidAppRequest');
