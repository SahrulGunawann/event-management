<?php


namespace Google\Service\AnalyticsReporting;

class MetricHeaderEntry extends \Google\Model
{
  
  public $name;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(MetricHeaderEntry::class, 'Google_Service_AnalyticsReporting_MetricHeaderEntry');
