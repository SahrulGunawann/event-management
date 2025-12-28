<?php


namespace Google\Service\DataprocMetastore;

class DataplexConfig extends \Google\Model
{
  protected $lakeResourcesType = Lake::class;
  protected $lakeResourcesDataType = 'map';

  
  public function setLakeResources($lakeResources)
  {
    $this->lakeResources = $lakeResources;
  }
  
  public function getLakeResources()
  {
    return $this->lakeResources;
  }
}


class_alias(DataplexConfig::class, 'Google_Service_DataprocMetastore_DataplexConfig');
