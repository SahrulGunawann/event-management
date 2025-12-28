<?php


namespace Google\Service\AlertCenter;

class ReportingRule extends \Google\Model
{
  
  public $alertDetails;
  
  public $name;
  
  public $query;

  
  public function setAlertDetails($alertDetails)
  {
    $this->alertDetails = $alertDetails;
  }
  
  public function getAlertDetails()
  {
    return $this->alertDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(ReportingRule::class, 'Google_Service_AlertCenter_ReportingRule');
