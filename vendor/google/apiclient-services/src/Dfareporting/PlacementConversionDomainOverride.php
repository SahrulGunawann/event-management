<?php


namespace Google\Service\Dfareporting;

class PlacementConversionDomainOverride extends \Google\Collection
{
  protected $collection_key = 'conversionDomains';
  protected $conversionDomainsType = PlacementSingleConversionDomain::class;
  protected $conversionDomainsDataType = 'array';

  
  public function setConversionDomains($conversionDomains)
  {
    $this->conversionDomains = $conversionDomains;
  }
  
  public function getConversionDomains()
  {
    return $this->conversionDomains;
  }
}


class_alias(PlacementConversionDomainOverride::class, 'Google_Service_Dfareporting_PlacementConversionDomainOverride');
