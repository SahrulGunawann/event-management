<?php


namespace Google\Service\Connectors;

class SupportedRuntimeFeatures extends \Google\Model
{
  
  public $actionApis;
  
  public $entityApis;
  
  public $sqlQuery;

  
  public function setActionApis($actionApis)
  {
    $this->actionApis = $actionApis;
  }
  
  public function getActionApis()
  {
    return $this->actionApis;
  }
  
  public function setEntityApis($entityApis)
  {
    $this->entityApis = $entityApis;
  }
  
  public function getEntityApis()
  {
    return $this->entityApis;
  }
  
  public function setSqlQuery($sqlQuery)
  {
    $this->sqlQuery = $sqlQuery;
  }
  
  public function getSqlQuery()
  {
    return $this->sqlQuery;
  }
}


class_alias(SupportedRuntimeFeatures::class, 'Google_Service_Connectors_SupportedRuntimeFeatures');
