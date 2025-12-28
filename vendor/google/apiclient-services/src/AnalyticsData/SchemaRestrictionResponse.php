<?php


namespace Google\Service\AnalyticsData;

class SchemaRestrictionResponse extends \Google\Collection
{
  protected $collection_key = 'activeMetricRestrictions';
  protected $activeMetricRestrictionsType = ActiveMetricRestriction::class;
  protected $activeMetricRestrictionsDataType = 'array';

  
  public function setActiveMetricRestrictions($activeMetricRestrictions)
  {
    $this->activeMetricRestrictions = $activeMetricRestrictions;
  }
  
  public function getActiveMetricRestrictions()
  {
    return $this->activeMetricRestrictions;
  }
}


class_alias(SchemaRestrictionResponse::class, 'Google_Service_AnalyticsData_SchemaRestrictionResponse');
