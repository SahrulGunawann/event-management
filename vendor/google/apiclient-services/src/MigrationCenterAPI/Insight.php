<?php


namespace Google\Service\MigrationCenterAPI;

class Insight extends \Google\Model
{
  protected $genericInsightType = GenericInsight::class;
  protected $genericInsightDataType = '';
  protected $migrationInsightType = MigrationInsight::class;
  protected $migrationInsightDataType = '';

  
  public function setGenericInsight(GenericInsight $genericInsight)
  {
    $this->genericInsight = $genericInsight;
  }
  
  public function getGenericInsight()
  {
    return $this->genericInsight;
  }
  
  public function setMigrationInsight(MigrationInsight $migrationInsight)
  {
    $this->migrationInsight = $migrationInsight;
  }
  
  public function getMigrationInsight()
  {
    return $this->migrationInsight;
  }
}


class_alias(Insight::class, 'Google_Service_MigrationCenterAPI_Insight');
