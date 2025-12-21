<?php


namespace Google\Service\Sheets;

class DataSourceSpec extends \Google\Collection
{
  protected $collection_key = 'parameters';
  protected $bigQueryType = BigQueryDataSourceSpec::class;
  protected $bigQueryDataType = '';
  protected $lookerType = LookerDataSourceSpec::class;
  protected $lookerDataType = '';
  protected $parametersType = DataSourceParameter::class;
  protected $parametersDataType = 'array';

  
  public function setBigQuery(BigQueryDataSourceSpec $bigQuery)
  {
    $this->bigQuery = $bigQuery;
  }
  
  public function getBigQuery()
  {
    return $this->bigQuery;
  }
  
  public function setLooker(LookerDataSourceSpec $looker)
  {
    $this->looker = $looker;
  }
  
  public function getLooker()
  {
    return $this->looker;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(DataSourceSpec::class, 'Google_Service_Sheets_DataSourceSpec');
