<?php


namespace Google\Service\Sheets;

class BigQueryQuerySpec extends \Google\Model
{
  
  public $rawQuery;

  
  public function setRawQuery($rawQuery)
  {
    $this->rawQuery = $rawQuery;
  }
  
  public function getRawQuery()
  {
    return $this->rawQuery;
  }
}


class_alias(BigQueryQuerySpec::class, 'Google_Service_Sheets_BigQueryQuerySpec');
