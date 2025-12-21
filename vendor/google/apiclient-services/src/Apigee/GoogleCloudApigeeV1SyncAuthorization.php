<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SyncAuthorization extends \Google\Collection
{
  protected $collection_key = 'identities';
  
  public $etag;
  
  public $identities;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setIdentities($identities)
  {
    $this->identities = $identities;
  }
  
  public function getIdentities()
  {
    return $this->identities;
  }
}


class_alias(GoogleCloudApigeeV1SyncAuthorization::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SyncAuthorization');
