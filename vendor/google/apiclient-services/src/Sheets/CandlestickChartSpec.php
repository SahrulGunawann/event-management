<?php


namespace Google\Service\Sheets;

class CandlestickChartSpec extends \Google\Collection
{
  protected $collection_key = 'data';
  protected $dataType = CandlestickData::class;
  protected $dataDataType = 'array';
  protected $domainType = CandlestickDomain::class;
  protected $domainDataType = '';

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setDomain(CandlestickDomain $domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
}


class_alias(CandlestickChartSpec::class, 'Google_Service_Sheets_CandlestickChartSpec');
