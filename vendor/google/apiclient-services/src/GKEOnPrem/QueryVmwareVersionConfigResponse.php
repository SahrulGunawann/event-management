<?php


namespace Google\Service\GKEOnPrem;

class QueryVmwareVersionConfigResponse extends \Google\Collection
{
  protected $collection_key = 'versions';
  protected $versionsType = VmwareVersionInfo::class;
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


class_alias(QueryVmwareVersionConfigResponse::class, 'Google_Service_GKEOnPrem_QueryVmwareVersionConfigResponse');
