<?php


namespace Google\Service\Bigquery;

class QueryInfo extends \Google\Model
{
  
  public $optimizationDetails;

  
  public function setOptimizationDetails($optimizationDetails)
  {
    $this->optimizationDetails = $optimizationDetails;
  }
  
  public function getOptimizationDetails()
  {
    return $this->optimizationDetails;
  }
}


class_alias(QueryInfo::class, 'Google_Service_Bigquery_QueryInfo');
