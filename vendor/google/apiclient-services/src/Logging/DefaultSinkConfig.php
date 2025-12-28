<?php


namespace Google\Service\Logging;

class DefaultSinkConfig extends \Google\Collection
{
  
  public const MODE_FILTER_WRITE_MODE_UNSPECIFIED = 'FILTER_WRITE_MODE_UNSPECIFIED';
  
  public const MODE_APPEND = 'APPEND';
  
  public const MODE_OVERWRITE = 'OVERWRITE';
  protected $collection_key = 'exclusions';
  protected $exclusionsType = LogExclusion::class;
  protected $exclusionsDataType = 'array';
  
  public $filter;
  
  public $mode;

  
  public function setExclusions($exclusions)
  {
    $this->exclusions = $exclusions;
  }
  
  public function getExclusions()
  {
    return $this->exclusions;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(DefaultSinkConfig::class, 'Google_Service_Logging_DefaultSinkConfig');
