<?php


namespace Google\Service\BackupforGKE;

class Filter extends \Google\Collection
{
  protected $collection_key = 'inclusionFilters';
  protected $exclusionFiltersType = ResourceSelector::class;
  protected $exclusionFiltersDataType = 'array';
  protected $inclusionFiltersType = ResourceSelector::class;
  protected $inclusionFiltersDataType = 'array';

  
  public function setExclusionFilters($exclusionFilters)
  {
    $this->exclusionFilters = $exclusionFilters;
  }
  
  public function getExclusionFilters()
  {
    return $this->exclusionFilters;
  }
  
  public function setInclusionFilters($inclusionFilters)
  {
    $this->inclusionFilters = $inclusionFilters;
  }
  
  public function getInclusionFilters()
  {
    return $this->inclusionFilters;
  }
}


class_alias(Filter::class, 'Google_Service_BackupforGKE_Filter');
