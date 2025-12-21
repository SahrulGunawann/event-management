<?php


namespace Google\Service\TrafficDirectorService;

class OrMatcher extends \Google\Collection
{
  protected $collection_key = 'valueMatchers';
  protected $valueMatchersType = ValueMatcher::class;
  protected $valueMatchersDataType = 'array';

  
  public function setValueMatchers($valueMatchers)
  {
    $this->valueMatchers = $valueMatchers;
  }
  
  public function getValueMatchers()
  {
    return $this->valueMatchers;
  }
}


class_alias(OrMatcher::class, 'Google_Service_TrafficDirectorService_OrMatcher');
