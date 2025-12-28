<?php


namespace Google\Service\TrafficDirectorService;

class ListMatcher extends \Google\Model
{
  protected $oneOfType = ValueMatcher::class;
  protected $oneOfDataType = '';

  
  public function setOneOf(ValueMatcher $oneOf)
  {
    $this->oneOf = $oneOf;
  }
  
  public function getOneOf()
  {
    return $this->oneOf;
  }
}


class_alias(ListMatcher::class, 'Google_Service_TrafficDirectorService_ListMatcher');
