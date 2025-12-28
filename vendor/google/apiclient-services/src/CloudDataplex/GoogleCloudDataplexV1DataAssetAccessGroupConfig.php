<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataAssetAccessGroupConfig extends \Google\Collection
{
  protected $collection_key = 'iamRoles';
  
  public $iamRoles;

  
  public function setIamRoles($iamRoles)
  {
    $this->iamRoles = $iamRoles;
  }
  
  public function getIamRoles()
  {
    return $this->iamRoles;
  }
}


class_alias(GoogleCloudDataplexV1DataAssetAccessGroupConfig::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataAssetAccessGroupConfig');
