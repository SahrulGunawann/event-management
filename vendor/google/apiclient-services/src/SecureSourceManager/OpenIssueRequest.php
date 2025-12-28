<?php


namespace Google\Service\SecureSourceManager;

class OpenIssueRequest extends \Google\Model
{
  
  public $etag;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
}


class_alias(OpenIssueRequest::class, 'Google_Service_SecureSourceManager_OpenIssueRequest');
