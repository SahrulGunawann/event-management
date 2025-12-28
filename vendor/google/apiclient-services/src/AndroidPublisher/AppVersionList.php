<?php


namespace Google\Service\AndroidPublisher;

class AppVersionList extends \Google\Collection
{
  protected $collection_key = 'versionCodes';
  
  public $versionCodes;

  
  public function setVersionCodes($versionCodes)
  {
    $this->versionCodes = $versionCodes;
  }
  
  public function getVersionCodes()
  {
    return $this->versionCodes;
  }
}


class_alias(AppVersionList::class, 'Google_Service_AndroidPublisher_AppVersionList');
