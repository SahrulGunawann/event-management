<?php


namespace Google\Service\Spanner;

class DdlStatementActionInfo extends \Google\Collection
{
  protected $collection_key = 'entityNames';
  
  public $action;
  
  public $entityNames;
  
  public $entityType;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setEntityNames($entityNames)
  {
    $this->entityNames = $entityNames;
  }
  
  public function getEntityNames()
  {
    return $this->entityNames;
  }
  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
}


class_alias(DdlStatementActionInfo::class, 'Google_Service_Spanner_DdlStatementActionInfo');
