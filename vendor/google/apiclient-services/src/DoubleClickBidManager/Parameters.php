<?php


namespace Google\Service\DoubleClickBidManager;

class Parameters extends \Google\Collection
{
  
  public const TYPE_REPORT_TYPE_UNSPECIFIED = 'REPORT_TYPE_UNSPECIFIED';
  
  public const TYPE_STANDARD = 'STANDARD';
  
  public const TYPE_INVENTORY_AVAILABILITY = 'INVENTORY_AVAILABILITY';
  
  public const TYPE_AUDIENCE_COMPOSITION = 'AUDIENCE_COMPOSITION';
  
  public const TYPE_FLOODLIGHT = 'FLOODLIGHT';
  
  public const TYPE_YOUTUBE = 'YOUTUBE';
  
  public const TYPE_GRP = 'GRP';
  
  public const TYPE_YOUTUBE_PROGRAMMATIC_GUARANTEED = 'YOUTUBE_PROGRAMMATIC_GUARANTEED';
  
  public const TYPE_REACH = 'REACH';
  
  public const TYPE_UNIQUE_REACH_AUDIENCE = 'UNIQUE_REACH_AUDIENCE';
  
  public const TYPE_FULL_PATH = 'FULL_PATH';
  
  public const TYPE_PATH_ATTRIBUTION = 'PATH_ATTRIBUTION';
  protected $collection_key = 'metrics';
  protected $filtersType = FilterPair::class;
  protected $filtersDataType = 'array';
  
  public $groupBys;
  
  public $metrics;
  protected $optionsType = Options::class;
  protected $optionsDataType = '';
  
  public $type;

  
  public function setFilters($filters)
  {
    $this->filters = $filters;
  }
  
  public function getFilters()
  {
    return $this->filters;
  }
  
  public function setGroupBys($groupBys)
  {
    $this->groupBys = $groupBys;
  }
  
  public function getGroupBys()
  {
    return $this->groupBys;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setOptions(Options $options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Parameters::class, 'Google_Service_DoubleClickBidManager_Parameters');
