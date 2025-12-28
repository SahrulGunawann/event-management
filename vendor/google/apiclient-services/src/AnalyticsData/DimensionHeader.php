<?php


namespace Google\Service\AnalyticsData;

class DimensionHeader extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(DimensionHeader::class, 'Google_Service_AnalyticsData_DimensionHeader');
