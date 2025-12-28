<?php


namespace Google\Service\Integrations;

class EnterpriseCrmCardsTabularData extends \Google\Collection
{
  protected $collection_key = 'rows';
  
  public $headers;
  protected $rowsType = EnterpriseCrmCardsRow::class;
  protected $rowsDataType = 'array';
  public $rows;

  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setRows($rows)
  {
    $this->rows = $rows;
  }
  
  public function getRows()
  {
    return $this->rows;
  }
}


class_alias(EnterpriseCrmCardsTabularData::class, 'Google_Service_Integrations_EnterpriseCrmCardsTabularData');
