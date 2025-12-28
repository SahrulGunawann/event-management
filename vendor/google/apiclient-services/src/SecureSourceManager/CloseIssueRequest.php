<?php


namespace Google\Service\SecureSourceManager;

class CloseIssueRequest extends \Google\Model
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


class_alias(CloseIssueRequest::class, 'Google_Service_SecureSourceManager_CloseIssueRequest');
