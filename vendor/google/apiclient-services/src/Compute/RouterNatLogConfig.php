<?php


namespace Google\Service\Compute;

class RouterNatLogConfig extends \Google\Model
{
  
  public const FILTER_ALL = 'ALL';
  
  public const FILTER_ERRORS_ONLY = 'ERRORS_ONLY';
  
  public const FILTER_TRANSLATIONS_ONLY = 'TRANSLATIONS_ONLY';
  
  public $enable;
  
  public $filter;

  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(RouterNatLogConfig::class, 'Google_Service_Compute_RouterNatLogConfig');
