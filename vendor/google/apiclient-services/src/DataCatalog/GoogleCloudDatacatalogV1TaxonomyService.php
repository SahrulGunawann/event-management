<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1TaxonomyService extends \Google\Model
{
  
  public const NAME_MANAGING_SYSTEM_UNSPECIFIED = 'MANAGING_SYSTEM_UNSPECIFIED';
  
  public const NAME_MANAGING_SYSTEM_DATAPLEX = 'MANAGING_SYSTEM_DATAPLEX';
  
  public const NAME_MANAGING_SYSTEM_OTHER = 'MANAGING_SYSTEM_OTHER';
  
  public $identity;
  
  public $name;

  
  public function setIdentity($identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDatacatalogV1TaxonomyService::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1TaxonomyService');
