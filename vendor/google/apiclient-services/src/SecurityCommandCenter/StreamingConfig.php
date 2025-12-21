<?php


namespace Google\Service\SecurityCommandCenter;

class StreamingConfig extends \Google\Model
{
  
  public $filter;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(StreamingConfig::class, 'Google_Service_SecurityCommandCenter_StreamingConfig');
