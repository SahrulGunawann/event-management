<?php


namespace Google\Service\BackupforGKE;

class SetTagsRequest extends \Google\Model
{
  
  public $etag;
  
  public $requestId;
  
  public $tags;

  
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
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(SetTagsRequest::class, 'Google_Service_BackupforGKE_SetTagsRequest');
