<?php


namespace Google\Service\Monitoring;

class LogMatch extends \Google\Model
{
  
  public $filter;
  
  public $labelExtractors;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setLabelExtractors($labelExtractors)
  {
    $this->labelExtractors = $labelExtractors;
  }
  
  public function getLabelExtractors()
  {
    return $this->labelExtractors;
  }
}


class_alias(LogMatch::class, 'Google_Service_Monitoring_LogMatch');
