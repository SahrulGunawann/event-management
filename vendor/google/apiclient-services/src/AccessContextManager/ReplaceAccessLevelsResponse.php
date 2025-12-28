<?php


namespace Google\Service\AccessContextManager;

class ReplaceAccessLevelsResponse extends \Google\Collection
{
  protected $collection_key = 'accessLevels';
  protected $accessLevelsType = AccessLevel::class;
  protected $accessLevelsDataType = 'array';

  
  public function setAccessLevels($accessLevels)
  {
    $this->accessLevels = $accessLevels;
  }
  
  public function getAccessLevels()
  {
    return $this->accessLevels;
  }
}


class_alias(ReplaceAccessLevelsResponse::class, 'Google_Service_AccessContextManager_ReplaceAccessLevelsResponse');
