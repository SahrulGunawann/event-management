<?php


namespace Google\Service\Sheets;

class BasicChartDomain extends \Google\Model
{
  protected $domainType = ChartData::class;
  protected $domainDataType = '';
  
  public $reversed;

  
  public function setDomain(ChartData $domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setReversed($reversed)
  {
    $this->reversed = $reversed;
  }
  
  public function getReversed()
  {
    return $this->reversed;
  }
}


class_alias(BasicChartDomain::class, 'Google_Service_Sheets_BasicChartDomain');
