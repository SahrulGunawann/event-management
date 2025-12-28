<?php


namespace Google\Service\GKEOnPrem;

class Versions extends \Google\Collection
{
  protected $collection_key = 'versions';
  protected $versionsType = Version::class;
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


class_alias(Versions::class, 'Google_Service_GKEOnPrem_Versions');
