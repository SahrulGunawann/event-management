<?php


namespace Google\Service\AccessContextManager;

class ReplaceAccessLevelsRequest extends \Google\Collection
{
  protected $collection_key = 'accessLevels';
  protected $accessLevelsType = AccessLevel::class;
  protected $accessLevelsDataType = 'array';
  
  public $etag;

  
  public function setAccessLevels($accessLevels)
  {
    $this->accessLevels = $accessLevels;
  }
  
  public function getAccessLevels()
  {
    return $this->accessLevels;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
}


class_alias(ReplaceAccessLevelsRequest::class, 'Google_Service_AccessContextManager_ReplaceAccessLevelsRequest');
