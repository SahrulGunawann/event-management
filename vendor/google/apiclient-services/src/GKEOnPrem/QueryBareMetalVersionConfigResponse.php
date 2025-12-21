<?php


namespace Google\Service\GKEOnPrem;

class QueryBareMetalVersionConfigResponse extends \Google\Collection
{
  protected $collection_key = 'versions';
  protected $versionsType = BareMetalVersionInfo::class;
  protected $versionsDataType = 'array';

  
  public function setVersions($versions)
  {
    $this->versions = $versions;
  }
  
  public function getVersions()
  {
    return $this->versions;
  }
}


class_alias(QueryBareMetalVersionConfigResponse::class, 'Google_Service_GKEOnPrem_QueryBareMetalVersionConfigResponse');
